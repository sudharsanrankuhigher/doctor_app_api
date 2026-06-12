<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OilLevel;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class OilController extends Controller {
    private function checkSchema() {
        if (!\Illuminate\Support\Facades\Schema::hasColumn('oil_levels', 'oils')) {
            \Illuminate\Support\Facades\Schema::table('oil_levels', function (\Illuminate\Database\Schema\Blueprint $table) {
                $table->json('oils')->nullable()->after('real_time_monthly_oil');
            });
        }

        $columnsToAdd = [];
        if (!\Illuminate\Support\Facades\Schema::hasColumn('oil_levels', 'guest_adults_count')) {
            $columnsToAdd['guest_adults_count'] = 'integer';
        }
        if (!\Illuminate\Support\Facades\Schema::hasColumn('oil_levels', 'guest_children_count')) {
            $columnsToAdd['guest_children_count'] = 'integer';
        }
        if (!\Illuminate\Support\Facades\Schema::hasColumn('oil_levels', 'guest_staying_days')) {
            $columnsToAdd['guest_staying_days'] = 'integer';
        }
        if (!\Illuminate\Support\Facades\Schema::hasColumn('oil_levels', 'guest_start_date')) {
            $columnsToAdd['guest_start_date'] = 'date';
        }

        if (!empty($columnsToAdd)) {
            \Illuminate\Support\Facades\Schema::table('oil_levels', function (\Illuminate\Database\Schema\Blueprint $table) use ($columnsToAdd) {
                foreach ($columnsToAdd as $col => $type) {
                    if ($type === 'integer') {
                        $table->integer($col)->nullable();
                    } elseif ($type === 'date') {
                        $table->date($col)->nullable();
                    }
                }
            });
        }
    }

    public function updateOrCreateOil(Request $request) {
        $this->checkSchema();

        $user = Auth::guard('api')->user();

        if (!$user) {
            return response()->json([
                'status' => 401,
                'message' => 'Unauthorized',
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'total_family_count' => 'required|integer',
            'adults_count' => 'nullable|integer',
            'child_count' => 'nullable|integer',
            'child_age' => 'nullable|array',
            'estimated_monthly_oil' => 'required|integer',
            'guest_adults_count' => 'nullable|integer',
            'guest_children_count' => 'nullable|integer',
            'guest_staying_days' => 'nullable|integer',
            'guest_start_date' => 'nullable|date_format:Y-m-d',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 409,
                'message' => $validator->errors()->first(),
            ], 409);
        }

        $oil = OilLevel::where('user_id', $user->id)->first();

        if (!$oil) {
            $oil = new OilLevel();
            $oil->user_id = $user->id;
        }

        if ($request->has('total_family_count')) {
            $oil->total_family_count = $request->total_family_count;
        }

        if ($request->has('adults_count')) {
            $oil->adults_count = $request->adults_count;
        }

        if ($request->has('child_count')) {
            $oil->child_count = $request->child_count;
        }

        if ($request->has('child_age')) {
            $oil->child_age = $request->child_age;
        }

        if ($request->has('estimated_monthly_oil')) {

            $oil->estimated_monthly_oil = $request->estimated_monthly_oil;

            $daysInMonth = Carbon::now()->daysInMonth;

            $oil->perday_oil_usage = round($request->estimated_monthly_oil / $daysInMonth, 2);
        }

        if ($request->has('guest_staying_days')) {
            if ($request->guest_staying_days > 0) {
                $oil->guest_adults_count = $request->guest_adults_count ?? 0;
                $oil->guest_children_count = $request->guest_children_count ?? 0;
                $oil->guest_staying_days = $request->guest_staying_days;
                $oil->guest_start_date = $request->guest_start_date ?? \Carbon\Carbon::now()->format('Y-m-d');
            } else {
                $oil->guest_adults_count = null;
                $oil->guest_children_count = null;
                $oil->guest_staying_days = null;
                $oil->guest_start_date = null;
            }
        }

        $oil->save();

        return response()->json([
            'status' => 200,
            'message' => 'Oil level saved successfully',
        ]);
    }

    public function updateRealtimeOil(Request $request) {
        $user = Auth::guard('api')->user();

        if (!$user) {
            return response()->json([
                'status' => 401,
                'message' => 'Unauthorized'
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'real_time_monthly_oil' => 'required|integer'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 409,
                'message' => $validator->errors()->first()
            ], 409);
        }

        $oil = OilLevel::where('user_id', $user->id)->first();

if ($oil) {
    $currentMonth = \Carbon\Carbon::now()->format('Y-m');

    $lastUpdatedMonth = $oil->updated_at
        ? \Carbon\Carbon::parse($oil->updated_at)->format('Y-m')
        : null;

    if ($lastUpdatedMonth != $currentMonth) {
        $oil->real_time_monthly_oil = 0;
        $oil->save();
    }
}

        OilLevel::updateOrCreate(
            ['user_id' => $user->id],
            ['real_time_monthly_oil' => $request->real_time_monthly_oil]
        );

        return response()->json([
            'status' => 200,
            'message' => 'Realtime monthly oil saved successfully',
        ]);
    }

    public function getOilUsage() {
        $this->checkSchema();

        $user = Auth::guard('api')->user();

        $oil = OilLevel::where('user_id', $user->id)->first();

        if ($oil) {
            $currentMonth = \Carbon\Carbon::now()->format('Y-m');

            $lastUpdatedMonth = $oil->updated_at
                ? \Carbon\Carbon::parse($oil->updated_at)->format('Y-m')
                : null;

            if ($lastUpdatedMonth != $currentMonth) {
                $oil->real_time_monthly_oil = 0;
                $oil->save();
            }

            if ($oil->guest_start_date && $oil->guest_staying_days) {
                $startDate = \Carbon\Carbon::parse($oil->guest_start_date)->startOfDay();
                $endDate = $startDate->copy()->addDays($oil->guest_staying_days)->startOfDay();
                $today = \Carbon\Carbon::now()->startOfDay();

                if ($today->greaterThanOrEqualTo($endDate)) {
                    $oil->guest_adults_count = null;
                    $oil->guest_children_count = null;
                    $oil->guest_staying_days = null;
                    $oil->guest_start_date = null;
                    $oil->save();
                }
            }
        }

        $update = $oil ? true : false;

        if (!$oil) {
            return response()->json([
                'status' => 404,
                'message' => 'Oil data not found',
                'data' => []
            ]);
        }

        $baseFamilyEstimated = 0;
        $baseFamilyEstimated += $oil->adults_count * 500;
        $childAges = $oil->child_age ?? [];

        foreach ($childAges as $age) {
            if ($age >= 16 && $age <= 17) {
                $baseFamilyEstimated += 450;
            } elseif ($age >= 14 && $age <= 15) {
                $baseFamilyEstimated += 400;
            } elseif ($age >= 12 && $age <= 13) {
                $baseFamilyEstimated += 350;
            } elseif ($age >= 9 && $age <= 11) {
                $baseFamilyEstimated += 300;
            } elseif ($age >= 6 && $age <= 8) {
                $baseFamilyEstimated += 250;
            } elseif ($age >= 4 && $age <= 5) {
                $baseFamilyEstimated += 200;
            } elseif ($age == 3) {
                $baseFamilyEstimated += 150;
            } elseif ($age >= 1 && $age <= 2) {
                $baseFamilyEstimated += 100;
            }
        }

        $daysInMonth = Carbon::now()->daysInMonth;
        $currentDay = Carbon::now()->day;
        $remainingDays = $daysInMonth - $currentDay;

        $familyDailyRate = $baseFamilyEstimated / $daysInMonth;

        $guestDailyOil = 0;
        $pastGuestDays = 0;
        $remainingGuestDays = 0;
        $guestRemainingDays = 0;

        if ($oil->guest_start_date && $oil->guest_staying_days) {
            $guestDailyOil = (($oil->guest_adults_count ?? 0) * 500 / 30) + (($oil->guest_children_count ?? 0) * 300 / 30);

            $startDate = \Carbon\Carbon::parse($oil->guest_start_date)->startOfDay();
            $stayDays = $oil->guest_staying_days;

            $currentMonth = \Carbon\Carbon::now()->format('Y-m');
            $today = \Carbon\Carbon::now()->startOfDay();
            $endDate = $startDate->copy()->addDays($stayDays)->startOfDay();

            for ($i = 0; $i < $stayDays; $i++) {
                $day = $startDate->copy()->addDays($i)->startOfDay();

                if ($day->format('Y-m') === $currentMonth) {
                    if ($day->lessThanOrEqualTo($today)) {
                        $pastGuestDays++;
                    } else {
                        $remainingGuestDays++;
                    }
                }
            }

            if ($today->lessThan($endDate)) {
                $guestRemainingDays = $today->diffInDays($endDate);
            }
        }

        $guestOilInMonth = $guestDailyOil * ($pastGuestDays + $remainingGuestDays);
        $estimatedOil = $baseFamilyEstimated + $guestOilInMonth;

        $expectedUsage = round(($familyDailyRate * $currentDay) + ($guestDailyOil * $pastGuestDays), 2);
        $remaining = round(($familyDailyRate * $remainingDays) + ($guestDailyOil * $remainingGuestDays), 2);
        $perDay = $remainingDays > 0 ? round($remaining / $remainingDays, 2) : 0;

        $oldOil = $oil->real_time_monthly_oil ?? 0;
        $oldPerDay = $currentDay > 0 ? ($oldOil / $currentDay) : 0;
        $oldRemaining = $remainingDays > 0 ? round($oldPerDay * $remainingDays, 2) : 0;

        $differenceOil = $oldOil - $expectedUsage;

        // Message Logic
        if ($differenceOil > 0) {
            $message = "Oil usage is higher than expected. Please use only the remaining oil for the rest of this month.";
        } else {
            $message = "Your oil usage is on the correct track. Keep maintaining the same usage for the rest of the month.";
        }

        return response()->json([
            'status' => 200,
            'message' => 'success',
            'data' => [
                'update' => $update,
                'month' => Carbon::now()->format('F'),
                'total_family_count' => $oil->total_family_count ?? 0,
                'child_count' => $oil->child_count ?? 0,
                'child_age' => $oil->child_age ?? [],
                'estimated_monthly_oil' => $estimatedOil > 0 ? (int) round($estimatedOil) : 0,
                'adults_count' => $oil->adults_count ?? 0,
                'old_monthly_oil' => $oil->real_time_monthly_oil
                    ? $oil->real_time_monthly_oil : 0,
                 'old_remaining_oil' => $oldRemaining,
                'remaining_monthly_oil' => $remaining,
                'per_day_oil_usage' => $perDay > 0 ? $perDay : 0,
                'oil_message' => $message,
                'oils' => $oil->oils ?? [],
                'guest_adults_count' => $oil->guest_adults_count ?? 0,
                'guest_children_count' => $oil->guest_children_count ?? 0,
                'guest_staying_days' => $oil->guest_staying_days ?? 0,
                'guest_start_date' => $oil->guest_start_date,
                'guest_remaining_days' => $guestRemainingDays,
            ]
        ]);
    }

    public function updateConsumptionOil(Request $request) {
        $this->checkSchema();

        $user = Auth::guard('api')->user();

        if (!$user) {
            return response()->json([
                'status' => 401,
                'message' => 'Unauthorized',
            ], 401);
        }

        $oilsData = null;
        if ($request->isJson()) {
            $decoded = json_decode($request->getContent(), true);
            if (is_array($decoded)) {
                if (isset($decoded[0]) && is_array($decoded[0])) {
                    $oilsData = $decoded;
                } elseif (isset($decoded['oils']) && is_array($decoded['oils'])) {
                    $oilsData = $decoded['oils'];
                }
            }
        }

        if (!$oilsData) {
            $oilsData = $request->input('oils') ?? $request->all();
        }

        if (is_array($oilsData)) {
            $cleanedOils = [];
            foreach ($oilsData as $item) {
                if (is_array($item) && isset($item['oil_name'])) {
                    $cleanedOils[] = [
                        'oil_name' => (string) $item['oil_name'],
                        'oil_amount' => (string) ($item['oil_amount'] ?? '0'),
                    ];
                }
            }
            $oilsData = $cleanedOils;
        } else {
            $oilsData = [];
        }

        $oil = OilLevel::where('user_id', $user->id)->first();

        if (!$oil) {
            $oil = new OilLevel();
            $oil->user_id = $user->id;
        }

        $oil->oils = $oilsData;
        $oil->save();

        return response()->json([
            'status' => 200,
            'message' => 'Consumption oil saved successfully',
            'data' => [
                'oils' => $oil->oils ?? []
            ]
        ]);
    }
}
