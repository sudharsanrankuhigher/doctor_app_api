<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Disease;
use App\Models\Category;



class HealthController extends Controller {
    public function getSymptoms(): JsonResponse {
      $user = Auth::guard('api')->user();

    if (!$user) {
        return response()->json([
            'status' => 401,
            'message' => 'Unauthorized'
        ], 401);
    }

    $categories = Category::with('subCategories:id,name,category_id')
        ->get(['id', 'name']);

    $data = $categories->map(function ($category) {
        return [
            'id' => $category->id,
            'category' => $category->name,
            'sub_categories' => $category->subCategories->map(function ($sub) {
                return [
                    'id' => $sub->id,
                    'name' => $sub->name
                ];
            })
        ];
    });

    return response()->json([
        'status' => 200,
        'message' => 'fetch symptoms',
        'data' => $data
    ]);
    }

    public function step1(Request $request) {
        $user = Auth::guard('api')->user();
        if (!$user) {
            return response()->json([
                'status' => 401,
                'message' => 'Unauthorized'
            ], 401);
        }
        $validator = Validator::make($request->all(), [
            'symptoms.primary' => 'required|string|exists:categories,name',
            'duration' => 'required|string',
            'progression' => 'required|string',
            'intensity_of_pain' => 'required|string',
            'personal_history.Smoke' => 'required|in:yes,no',
            'personal_history.Alcohol' => 'required|in:yes,no',
            'personal_history.Hypertension' => 'required|in:yes,no',
            'personal_history.Diabetes' => 'required|in:yes,no',
            'diet_type' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $primary = $request->input('symptoms.primary');
        $duration = $request->input('duration');
        $progression = $request->input('progression');
        $intensity = ucfirst($request->input('intensity_of_pain'));
        $dietType = $request->input('diet_type');
        $history = $request->input('personal_history');

        $category = Category::where('name', $primary)->first();

        if (!$category) {
            return response()->json([
                'status' => 404,
                'message' => 'Primary symptom not found'
            ]);
        }

        $durationNormalized = strtolower(preg_replace('/[\s\(\)]/', '', $duration));

        $query = Disease::where('category_id', $category->id)
            ->whereRaw("LOWER(REPLACE(REPLACE(REPLACE(duration,' ',''),'(',''),')','')) LIKE ?", ["%{$durationNormalized}%"])
            ->where('progression', 'like', "%$progression%")
            ->where('intensity', 'like', "%$intensity%")
            ->where('diet_type', 'like', "%$dietType%")
            ->where('smoking', 'like', "%" . strtolower($history['Smoke']) . "%")
            ->where('alcohol_use', 'like', "%" . strtolower($history['Alcohol']) . "%")
            ->where('hypertens', 'like', "%" . strtolower($history['Hypertension']) . "%")
            ->where('diabetes', 'like', "%" . strtolower($history['Diabetes']) . "%");
        $results = $query->get();

        return response()->json([
            'status' => 200,
            'message' => 'Successfully fetched symptoms',
            'secondary_symptoms' => $results->pluck('secondary_symptom')->unique()->values(),
            'tertiary_symptoms' => $results->pluck('tertiary_symptom')->unique()->values(),
        ]);
    }

    public function step2(Request $request) {

        /** @var \App\Models\User $user */
        $user = Auth::guard('api')->user();
        if (!$user) {
            return response()->json([
                'status' => 401,
                'message' => 'Unauthorized'
            ], 401);
        }
        $request->validate([
            'primary' => 'required|string|exists:categories,name',
            'secondary' => 'required|string',
            'tertiary' => 'nullable|string'
        ]);
        $primary = $request->input('primary');
        $secondary = $request->input('secondary');
        $tertiary = $request->input('tertiary');

        $category = Category::where('name', $primary)->first();

        if (!$category) {
            return response()->json([
                'status' => 404,
                'message' => 'Primary symptom not found'
            ]);
        }

        $query = Disease::where('category_id', $category->id)
            ->where('secondary_symptom', 'like', "%$secondary%");

        if (!empty($tertiary)) {
            $query->where('tertiary_symptom', 'like', "%$tertiary%");
        }

        $disease = $query->first();

        if (!$disease) {
            return response()->json([
                'status' => 404,
                'message' => 'No matching disease found'
            ]);
        }

        if ($user && \Illuminate\Support\Facades\Schema::hasColumn('users', 'symptoms_count')) {
            $user->increment('symptoms_count');
        }

        return response()->json([
            'status' => 200,
            'message' => 'Successfully fetched disease',
            'disease_name' => $disease->disease_name,
            'probability' => $disease->probability,
            'reason' => $disease->reason
        ]);
    }

    public function getAssociatedSymptoms(Request $request): JsonResponse {
        $validator = Validator::make($request->all(), [
            'symptom_id' => 'required|exists:sub_categories,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $symptomId = $request->input('symptom_id');
        $associated = \App\Models\AssociatedSymptom::where('symptom_id', $symptomId)
            ->get(['id', 'associated_symptom']);

        return response()->json([
            'status' => 200,
            'message' => 'Successfully fetched associated symptoms',
            'data' => $associated
        ]);
    }

    public function diagnoseSymptoms(Request $request): JsonResponse {
        $validator = Validator::make($request->all(), [
            'symptom_id' => 'required|exists:sub_categories,id',
            'generalized_or_particular' => 'nullable|string|in:generalized,particular',
            'side' => 'nullable|string|in:left,right,left side,right side',
            'position' => 'nullable|string|in:upper,lower',
            'duration' => 'nullable|string',
            'progression' => 'nullable|string',
            'severity' => 'nullable|string',
            'risk_factors' => 'nullable|array',
            'associated_symptom_ids' => 'nullable|array',
            'additional_symptom_ids' => 'nullable|array',
            'additional_symptom_ids.*' => 'exists:sub_categories,id',
            'age' => 'nullable|integer',
            'gender' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::guard('api')->user();
        $profile = $user ? \App\Models\UserProfile::where('user_id', $user->id)->first() : null;

        // Extract and combine age, gender, and risk factors
        $age = $request->input('age') ?? ($profile ? $profile->age : null);
        $gender = $request->input('gender') ?? ($profile ? $profile->gender : null);
        
        $inputRiskFactors = $request->input('risk_factors') ?? [];
        if ($profile) {
            if ($profile->smoke === 'yes' && !in_array('Smoking', $inputRiskFactors)) {
                $inputRiskFactors[] = 'Smoking';
            }
            if ($profile->alcohol === 'yes' && !in_array('Alcohol', $inputRiskFactors)) {
                $inputRiskFactors[] = 'Alcohol';
            }
            if ($profile->medical_conditions) {
                $conds = strtolower($profile->medical_conditions);
                if (str_contains($conds, 'diabetes') && !in_array('Diabetes', $inputRiskFactors)) {
                    $inputRiskFactors[] = 'Diabetes';
                }
                if ((str_contains($conds, 'hypertension') || str_contains($conds, 'blood pressure')) && !in_array('High blood pressure', $inputRiskFactors)) {
                    $inputRiskFactors[] = 'High blood pressure';
                }
            }
        }

        $symptomId = $request->input('symptom_id');
        $additionalSymptomIds = $request->input('additional_symptom_ids') ?? [];
        $allSelectedSymptomIds = array_unique(array_merge([$symptomId], $additionalSymptomIds));

        $genOrPart = strtolower($request->input('generalized_or_particular') ?? '');
        $side = strtolower($request->input('side') ?? '');
        $position = strtolower($request->input('position') ?? '');
        $progression = strtolower($request->input('progression') ?? '');
        $severity = strtolower($request->input('severity') ?? '');
        $duration = strtolower($request->input('duration') ?? '');
        $associatedSymptomIds = $request->input('associated_symptom_ids') ?? [];

        // Fetch selected symptoms to get names and details
        $selectedSubs = \App\Models\SubCategory::whereIn('id', $allSelectedSymptomIds)->get();

        // Extract side, position, genOrPart from selected symptoms names if they are null/empty
        foreach ($selectedSubs as $sub) {
            $subName = strtolower($sub->name);
            if (empty($side)) {
                if (str_contains($subName, 'left side') || str_contains($subName, 'left-side')) {
                    $side = 'left';
                } elseif (str_contains($subName, 'right side') || str_contains($subName, 'right-side')) {
                    $side = 'right';
                } elseif (str_contains($subName, 'left')) {
                    $side = 'left';
                } elseif (str_contains($subName, 'right')) {
                    $side = 'right';
                }
            }
            if (empty($position)) {
                if (str_contains($subName, 'upper')) {
                    $position = 'upper';
                } elseif (str_contains($subName, 'lower')) {
                    $position = 'lower';
                }
            }
            if (empty($genOrPart)) {
                if (str_contains($subName, 'generalized')) {
                    $genOrPart = 'generalized';
                } elseif (str_contains($subName, 'particular') || str_contains($subName, 'localized')) {
                    $genOrPart = 'particular';
                }
            }
        }

        $selectedSymptomNames = $selectedSubs->pluck('name')->map(function($name) {
            return strtolower(trim($name));
        })->toArray();

        $primarySub = $selectedSubs->firstWhere('id', $symptomId);
        $primarySymptomName = $primarySub ? strtolower($primarySub->name) : '';

        // Resolve selected symptom names to associated symptoms IDs in database
        if (!empty($selectedSymptomNames)) {
            $matchedAssociatedIds = \App\Models\AssociatedSymptom::where(function($query) use ($selectedSymptomNames) {
                foreach ($selectedSymptomNames as $name) {
                    $query->orWhereRaw('LOWER(associated_symptom) = ?', [$name])
                          ->orWhereRaw('LOWER(associated_symptom) LIKE ?', ["%{$name}%"]);
                }
            })
            ->pluck('id')
            ->toArray();
            
            $associatedSymptomIds = array_unique(array_merge($associatedSymptomIds, $matchedAssociatedIds));
        }

        // Query all diagnoses under the selected symptom IDs
        $diagnoses = \App\Models\Diagnosis::whereIn('symptom_id', $allSelectedSymptomIds)->get();

        // Fallback: if empty, query sibling symptoms under the same categories
        if ($diagnoses->isEmpty() && !$selectedSubs->isEmpty()) {
            $categoryIds = $selectedSubs->pluck('category_id')->unique()->toArray();
            $siblingIds = \App\Models\SubCategory::whereIn('category_id', $categoryIds)->pluck('id');
            $diagnoses = \App\Models\Diagnosis::whereIn('symptom_id', $siblingIds)->get();
        }

        $scoredDiagnoses = [];

        foreach ($diagnoses as $diag) {
            $scoredPoints = 0;
            $maxPoints = 0;

            // 1. Symptom match (Primary/Additional/Sibling)
            // Weight: Max 30 points
            $maxPoints += 30;
            if ($diag->symptom_id == $symptomId) {
                $scoredPoints += 30;
            } elseif (in_array($diag->symptom_id, $additionalSymptomIds)) {
                $scoredPoints += 20;
            } else {
                $scoredPoints += 10;
            }

            // 2. Associated Symptoms match
            // Weight: Max 30 points
            // Skip if not defined in DB
            $diagAssociatedIds = $diag->associated_symptoms;
            if (is_string($diagAssociatedIds)) {
                $diagAssociatedIds = json_decode($diagAssociatedIds, true);
            }
            if (!is_array($diagAssociatedIds)) {
                $diagAssociatedIds = [];
            }

            if (!empty($diagAssociatedIds)) {
                $maxPoints += 30;
                if (!empty($associatedSymptomIds)) {
                    $matches = array_intersect($diagAssociatedIds, $associatedSymptomIds);
                    $matchCount = count($matches);
                    $totalCount = count($diagAssociatedIds);
                    if ($totalCount > 0) {
                        $scoredPoints += ($matchCount / $totalCount) * 30;
                    }
                }
            }

            // 3. Risk Factors match
            // Weight: Max 15 points
            // Skip if not defined in DB
            $diagRiskFactors = [];
            if ($diag->risk_factors) {
                $decoded = json_decode($diag->risk_factors, true);
                if (is_array($decoded)) {
                    $diagRiskFactors = array_map('strtolower', array_map('trim', $decoded));
                } else {
                    $diagRiskFactors = array_map('strtolower', array_map('trim', explode(',', $diag->risk_factors)));
                }
            }

            if (!empty($diagRiskFactors)) {
                $maxPoints += 15;
                if (!empty($inputRiskFactors)) {
                    $lowercasedInputRisk = array_map('strtolower', $inputRiskFactors);
                    $matches = array_intersect($diagRiskFactors, $lowercasedInputRisk);
                    $matchCount = count($matches);
                    $totalCount = count($diagRiskFactors);
                    if ($totalCount > 0) {
                        $scoredPoints += ($matchCount / $totalCount) * 15;
                    }
                }
            }

            // 4. Severity match
            // Weight: Max 10 points
            // Skip if not defined in DB
            if (!empty($diag->severity)) {
                $maxPoints += 10;
                if ($severity && str_contains(strtolower($diag->severity), $severity)) {
                    $scoredPoints += 10;
                }
            }

            // 5. Progression match
            // Weight: Max 10 points
            // Skip if not defined in DB
            if (!empty($diag->progression)) {
                $maxPoints += 10;
                if ($progression && str_contains(strtolower($diag->progression), $progression)) {
                    $scoredPoints += 10;
                }
            }

            // 6. Generalized vs Particular (Side & Position)
            // Weight: Max 15 points
            $maxPoints += 15;
            $diagString = strtolower($diag->diagnosis);
            if ($genOrPart === 'generalized') {
                if (!str_contains($diagString, 'left') && !str_contains($diagString, 'right') &&
                    !str_contains($diagString, 'upper') && !str_contains($diagString, 'lower')) {
                    $scoredPoints += 15;
                }
            } elseif ($genOrPart === 'particular') {
                $partPoints = 0;
                if ($side) {
                    $cleanSide = str_replace(' side', '', $side);
                    if (str_contains($diagString, $cleanSide) || str_contains($primarySymptomName, $cleanSide)) {
                        $partPoints += 7.5;
                    }
                }
                if ($position) {
                    if (str_contains($diagString, $position) || str_contains($primarySymptomName, $position)) {
                        $partPoints += 7.5;
                    }
                }
                $scoredPoints += $partPoints;
            } else {
                $scoredPoints += 10;
            }

            // 7. Age match
            // Weight: Max 5 points
            // Skip if not defined in DB
            if (!empty($diag->age)) {
                $maxPoints += 5;
                if ($age) {
                    if (preg_match('/(\d+)\s*-\s*(\d+)/', $diag->age, $matches)) {
                        $minAge = (int)$matches[1];
                        $maxAge = (int)$matches[2];
                        if ($age >= $minAge && $age <= $maxAge) {
                            $scoredPoints += 5;
                        }
                    } elseif (is_numeric(trim($diag->age))) {
                        $diagAge = (int)trim($diag->age);
                        if (abs($age - $diagAge) <= 5) {
                            $scoredPoints += 5;
                        }
                    } else {
                        if (str_contains(strtolower($diag->age), (string)$age)) {
                            $scoredPoints += 5;
                        }
                    }
                }
            }

            // 8. Gender match
            // Weight: Max 5 points
            // Skip if not defined in DB
            if (!empty($diag->gender)) {
                $maxPoints += 5;
                if ($gender && strtolower($diag->gender) === strtolower($gender)) {
                    $scoredPoints += 5;
                }
            }

            // Calculate final percentage probability
            $probability = $maxPoints > 0 ? round(($scoredPoints / $maxPoints) * 100) : 0;
            $probability = min(100, max(0, $probability));

            // Fetch actual associated symptoms names
            $associatedNames = [];
            if (!empty($diagAssociatedIds)) {
                $associatedNames = \App\Models\AssociatedSymptom::whereIn('id', $diagAssociatedIds)
                    ->pluck('associated_symptom')
                    ->toArray();
            }

            $scoredDiagnoses[] = [
                'id' => $diag->id,
                'diagnosis' => $diag->diagnosis,
                'probability' => $probability . '%',
                'score' => (int)$probability,
                'associated_symptoms' => $associatedNames,
                'progression' => $diag->progression,
                'severity' => $diag->severity,
                'age' => $diag->age,
                'gender' => $diag->gender,
                'risk_factors' => $diagRiskFactors,
                'reason' => 'Calculated based on matching clinical factors'
            ];
        }

        // Sort by score descending
        usort($scoredDiagnoses, function ($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        // Take top 5
        $top5 = array_slice($scoredDiagnoses, 0, 5);

        // Track stats if user is authenticated
        if ($user) {
            if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'symptoms_count')) {
                $user->increment('symptoms_count');
            }

            // Save assessment results
            $symptomNamesList = $selectedSubs->pluck('name')->toArray();
            $symptomsString = implode(', ', $symptomNamesList);
            \App\Models\UserAssessment::create([
                'user_id' => $user->id,
                'symptoms' => $symptomsString,
                'results' => $top5
            ]);
        }

        return response()->json([
            'status' => 200,
            'message' => 'Successfully calculated diagnoses list',
            'data' => $top5
        ]);
    }

    public function getAssessments(): JsonResponse {
        $user = Auth::guard('api')->user();
        if (!$user) {
            return response()->json([
                'status' => 401,
                'message' => 'Unauthorized'
            ], 401);
        }

        $assessments = \App\Models\UserAssessment::where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'status' => 200,
            'message' => 'Successfully fetched assessments list',
            'data' => $assessments
        ]);
    }
}

