<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\UserProfile;
use App\Models\UserDoc;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ProfileController extends Controller {
    public function profileSetup(Request $request) {
        /** @var \App\Models\User $user */
        $user = Auth::guard('api')->user();

        if (!$user) {
            return response()->json([
                'status' => 401,
                'message' => 'Unauthorized',
            ], 401);
        }

        // Self-Healing Database check: dynamically add missing columns to user_profiles table if they don't exist
        if (!\Illuminate\Support\Facades\Schema::hasColumn('user_profiles', 'father_name')) {
            \Illuminate\Support\Facades\Schema::table('user_profiles', function (\Illuminate\Database\Schema\Blueprint $table) {
                $table->string('father_name')->nullable();
                $table->string('father_alive_status')->nullable();
                $table->string('father_any_health_issue')->nullable();
                $table->string('father_health_issue')->nullable();
                $table->string('father_heart_patient')->nullable();
                $table->string('father_heart_issue')->nullable();
                $table->string('mother_name')->nullable();
                $table->string('mother_alive_status')->nullable();
                $table->string('mother_any_health_issue')->nullable();
                $table->string('mother_health_issue')->nullable();
                $table->string('mother_heart_patient')->nullable();
                $table->string('mother_heart_issue')->nullable();
                $table->integer('sibling_count')->nullable();
                $table->string('sibling_type')->nullable();
                $table->integer('brother_count')->nullable();
                $table->integer('sister_count')->nullable();
                $table->string('any_siblings_passed_away')->nullable();
                $table->string('family_disease')->nullable();
                $table->string('working_history')->nullable();
                $table->string('smoke')->nullable();
                $table->string('other_drug')->nullable();
                $table->string('alcohol')->nullable();
                $table->string('often_drink')->nullable();
                $table->integer('childrens_count')->nullable();
                $table->string('since_married')->nullable();
                $table->string('partner_active')->nullable();
                $table->integer('first_active_age')->nullable();
                $table->string('partners')->nullable();
                $table->string('protection')->nullable();
            });
        }

            $validator = Validator::make($request->all(), [
                'first_name'                   => 'nullable|string',
                'last_name'                    => 'nullable|string',
                'image'                         => 'nullable|image|mimes:jpg,jpeg,png',
                'dob'                           => 'required|date',
                'age'                           => 'required|integer',
                'gender'                        => 'required|in:male,female,other',
                'occupation'                    => 'required|string',
                'marital_status'                => 'required|string',
                'child_count'                   => 'nullable|integer',
                'religion'                      => 'nullable|string',
                'location'                      => 'required|string',
                'citizenship'                   => 'required|string',
                'past_medical_status'           => 'nullable|string',
                'past_medical_history_type'     => 'nullable|string',
                'current_medical_status'        => 'nullable|string',
                'current_medical_history_type'  => 'nullable|string',
                'past_surgical_status'             => 'nullable|string',
                'past_surgical_history'            => 'nullable|string',
                'past_surgical_history_type'       => 'nullable|string',
                'allergies_to'                  => 'nullable|string',
                'how_cause_allergies'           => 'nullable|string',
                'previous_hospitalization'      => 'nullable|string',
                'previous_hospitalization_location' => 'nullable|string',
                'blood_group'                   => 'required|string',
                'height'                        => 'required|string',
                'weight'                        => 'required|string',
                'medical_conditions'            => 'nullable|string',
                
                'father_name'              => 'nullable|string',
                'father_alive_status'      => 'nullable|in:yes,no',
                'father_any_health_issue'   => 'nullable|in:yes,no',
                'father_health_issue'       => 'nullable|string',
                'father_heart_patient'     => 'nullable|in:yes,no',
                'father_heart_issue'       => 'nullable|string',

                'mother_name'              => 'nullable|string',
                'mother_alive_status'      => 'nullable|in:yes,no',
                'mother_any_health_issue'   => 'nullable|in:yes,no',
                'mother_health_issue'       => 'nullable|string',
                'mother_heart_patient'     => 'nullable|in:yes,no',
                'mother_heart_issue'       => 'nullable|string',

                'sibling_count'            => 'nullable|integer',
                'sibling_type'             => 'nullable|string',
                'brother_count'            => 'nullable|integer',
                'sister_count'             => 'nullable|integer',
                'any_siblings_passed_away' => 'nullable|in:yes,no',
                'family_disease'           => 'nullable|in:yes,no',

                'working_history'          => 'nullable|in:yes,no',
                'smoke'                    => 'nullable|in:yes,no',
                'other_drug'               => 'nullable|in:yes,no',
                'alcohol'                  => 'nullable|in:yes,no',
                'often_drink'              => 'nullable|string',

                'childrens_count'          => 'nullable|integer',
                'since_married'            => 'nullable|string',
                'partner_active'           => 'nullable|in:yes,no',
                'first_active_age'         => 'nullable|integer',
                'partners'                 => 'nullable|integer',
                'protection'               => 'nullable|in:yes,no',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 409,
                'message' => $validator->errors()->first(),
            ], 409);
        }

        if ($request->first_name) {
            $user->first_name = $request->first_name;
        }

        if ($request->last_name) {
            $user->last_name = $request->last_name;
        }

        $user->save();

        $profile = UserProfile::where('user_id', $user->id)->first();
        if (!$profile) {
            $profile = new UserProfile();
            $profile->user_id = $user->id;
        }

        if ($request->hasFile('image')) {
            $profile->image = $request->file('image')->store('profile', 'public');
        }


        $profile->dob                          = $request->dob;
        $profile->age                          = $request->age;
        $profile->gender                       = $request->gender;
        $profile->occupation                   = $request->occupation;
        $profile->marital_status               = $request->marital_status;
        $profile->child_count                  = $request->child_count;
        $profile->religion                     = $request->religion;
        $profile->location                     = $request->location;
        $profile->citizenship                  = $request->citizenship;
        $profile->past_medical_status          = $request->past_medical_status;
        $profile->past_medical_history_type    = $request->past_medical_history_type;
        $profile->current_medical_status       = $request->current_medical_status;
        $profile->current_medical_history_type = $request->current_medical_history_type;
        $profile->past_sugar_status            = $request->past_surgical_status ?? $request->past_sugar_status;
        $profile->past_sugar_history           = $request->past_surgical_history_type ?? $request->past_surgical_history ?? $request->past_sugar_history;
        $profile->allergies_to                 = $request->allergies_to;
        $profile->how_cause_allergies          = $request->how_cause_allergies;
        $profile->previous_hospitalization     = $request->previous_hospitalization;
        $profile->previous_hospitalization_location = $request->previous_hospitalization_location;
        $profile->blood_group                  = $request->blood_group;
        $profile->height                       = $request->height;
        $profile->weight                       = $request->weight;
        $profile->medical_conditions           = $request->medical_conditions;

        $profile->father_name              = $request->father_name;
        $profile->father_alive_status      = $request->father_alive_status;
        $profile->father_any_health_issue   = $request->father_any_health_issue;
        $profile->father_health_issue       = $request->father_health_issue;
        $profile->father_heart_patient     = $request->father_heart_patient;
        $profile->father_heart_issue       = $request->father_heart_issue;

        $profile->mother_name              = $request->mother_name;
        $profile->mother_alive_status      = $request->mother_alive_status;
        $profile->mother_any_health_issue   = $request->mother_any_health_issue;
        $profile->mother_health_issue       = $request->mother_health_issue;
        $profile->mother_heart_patient     = $request->mother_heart_patient;
        $profile->mother_heart_issue       = $request->mother_heart_issue;

        $profile->sibling_count            = $request->sibling_count;
        $profile->sibling_type             = $request->sibling_type;
        $profile->brother_count            = $request->brother_count;
        $profile->sister_count             = $request->sister_count;
        $profile->any_siblings_passed_away = $request->any_siblings_passed_away;
        $profile->family_disease           = $request->family_disease;

        $profile->working_history          = $request->working_history;
        $profile->smoke                    = $request->smoke;
        $profile->other_drug               = $request->other_drug;
        $profile->alcohol                  = $request->alcohol;
        $profile->often_drink              = $request->often_drink;

        $profile->childrens_count          = $request->childrens_count;
        $profile->since_married            = $request->since_married;
        $profile->partner_active           = $request->partner_active;
        $profile->first_active_age         = $request->first_active_age;
        $profile->partners                 = $request->partners;
        $profile->protection               = $request->protection;

        $profile->save();

        return response()->json([
            'status' => 200,
            'message'    => 'Successfully profile setup',
        ]);
    }

    public function userProfile(Request $request) {
        /** @var \App\Models\User $user */
        $user = Auth::guard('api')->user();

        if (!$user) {
            return response()->json([
                'status' => 401,
                'message' => 'Unauthorized',
            ], 401);
        }

        // Self-Healing Database check: dynamically add missing columns to user_profiles table if they don't exist
        if (!\Illuminate\Support\Facades\Schema::hasColumn('user_profiles', 'father_name')) {
            \Illuminate\Support\Facades\Schema::table('user_profiles', function (\Illuminate\Database\Schema\Blueprint $table) {
                $table->string('father_name')->nullable();
                $table->string('father_alive_status')->nullable();
                $table->string('father_any_health_issue')->nullable();
                $table->string('father_health_issue')->nullable();
                $table->string('father_heart_patient')->nullable();
                $table->string('father_heart_issue')->nullable();
                $table->string('mother_name')->nullable();
                $table->string('mother_alive_status')->nullable();
                $table->string('mother_any_health_issue')->nullable();
                $table->string('mother_health_issue')->nullable();
                $table->string('mother_heart_patient')->nullable();
                $table->string('mother_heart_issue')->nullable();
                $table->integer('sibling_count')->nullable();
                $table->string('sibling_type')->nullable();
                $table->integer('brother_count')->nullable();
                $table->integer('sister_count')->nullable();
                $table->string('any_siblings_passed_away')->nullable();
                $table->string('family_disease')->nullable();
                $table->string('working_history')->nullable();
                $table->string('smoke')->nullable();
                $table->string('other_drug')->nullable();
                $table->string('alcohol')->nullable();
                $table->string('often_drink')->nullable();
                $table->integer('childrens_count')->nullable();
                $table->string('since_married')->nullable();
                $table->string('partner_active')->nullable();
                $table->integer('first_active_age')->nullable();
                $table->string('partners')->nullable();
                $table->string('protection')->nullable();
            });
        }

        $profile = UserProfile::where('user_id', $user->id)->first();

        if (!$profile) {
            return response()->json([
                'status' => 404,
                'message' => 'Profile not found',
            ], 404);
        }

        $completionPercentage = $this->calculateProfileCompletion($profile, $user);

        return response()->json([
            "status" => 200,
            "message" => "Profile fetched successfully",
            "data" => [
                "profile_completion_percentage" => (int) $completionPercentage,
                "image" => $profile->image ? asset('storage/' . $profile->image) : null,
                "name" => $user->first_name . ' ' . $user->last_name,
                "dob" => $profile->dob,
                "age" => $profile->age,
                "gender" => $profile->gender,
                "occupation" => $profile->occupation,
                "marital_status" => $profile->marital_status,
                "child_count" => $profile->child_count,
                "religion" => $profile->religion,
                "location" => $profile->location,
                "citizenship" => $profile->citizenship,
                "past_medical_status" => $profile->past_medical_status,
                "past_medical_history_type" => $profile->past_medical_history_type,
                "current_medical_status" => $profile->current_medical_status,
                "current_medical_history_type" => $profile->current_medical_history_type,
                "past_sugar_status" => $profile->past_sugar_status,
                "past_sugar_history" => $profile->past_sugar_history,
                "allergies_to" => $profile->allergies_to,
                "how_cause_allergies" => $profile->how_cause_allergies,
                "previous_hospitalization" => $profile->previous_hospitalization,
                "previous_hospitalization_location" => $profile->previous_hospitalization_location,
                "blood_group" => $profile->blood_group,
                "height" => $profile->height,
                "weight" => $profile->weight,
                "medical_conditions" => $profile->medical_conditions,


            "father_name" => $profile->father_name,
            "father_alive_status" => $profile->father_alive_status,
            "father_any_health_issue" => $profile->father_any_health_issue,
            "father_health_issue" => $profile->father_health_issue,
            "father_heart_patient" => $profile->father_heart_patient,
            "father_heart_issue" => $profile->father_heart_issue,

            "mother_name" => $profile->mother_name,
            "mother_alive_status" => $profile->mother_alive_status,
            "mother_any_health_issue" => $profile->mother_any_health_issue,
            "mother_health_issue" => $profile->mother_health_issue,
            "mother_heart_patient" => $profile->mother_heart_patient,
            "mother_heart_issue" => $profile->mother_heart_issue,

            "sibling_count" => $profile->sibling_count,
            "sibling_type" => $profile->sibling_type,
            "brother_count" => $profile->brother_count,
            "sister_count" => $profile->sister_count,
            "any_siblings_passed_away" => $profile->any_siblings_passed_away,
            "family_disease" => $profile->family_disease,

            "working_history" => $profile->working_history,
            "smoke" => $profile->smoke,
            "other_drug" => $profile->other_drug,
            "alcohol" => $profile->alcohol,
            "often_drink" => $profile->often_drink,

            "childrens_count" => $profile->childrens_count,
            "since_married" => $profile->since_married,
            "partner_active" => $profile->partner_active,
            "first_active_age" => $profile->first_active_age,
            "partners" => $profile->partners,
            "protection" => $profile->protection,
            ]
        ]);
    }


    public function getUserDocs() {
        $user = Auth::guard('api')->user();
        if (!$user) {
            return response()->json([
                'status' => 401,
                'message' => 'Unauthorized',
            ], 401);
        }
      $docs = UserDoc::where('user_id', $user->id)
                    ->orderBy('id', 'desc')
                    ->get();

        $files = [];

        foreach ($docs as $doc) {
            $files[] = [
                'file_id' => $doc->id,
                'file_name' => $doc->name,
                'file_type' => $doc->type,
                'file_url' => asset('storage/' . $doc->file),
                'created_at' => $doc->created_at->toDateTimeString(),
                'updated_at' => $doc->updated_at->toDateTimeString(),
            ];
        }

        return response()->json([
            'status' => 200,
            'message' => 'success',
            'files' => $files
        ]);
    }


    public function uploadUserDoc(Request $request) {
        $user = Auth::guard('api')->user();

        if (!$user) {
            return response()->json([
                'status' => 401,
                'message' => 'Unauthorized',
            ], 401);
        }
        $request->validate([
            'file_name' => 'required|string',
            'file' => 'required|mimes:jpg,jpeg,png,pdf,doc,docx|max:20480',
        ]);

        $uploadedFile = $request->file('file');
        $extension = $uploadedFile->getClientOriginalExtension();

        if (in_array($extension, ['jpg', 'jpeg', 'png'])) {
            $type = 'image';
        } elseif ($extension == 'pdf') {
            $type = 'pdf';
        } else {
            $type = 'doc';
        }

        $path = $uploadedFile->store('user_docs', 'public');

        $doc = new UserDoc();
        $doc->user_id = $user->id;
        $doc->name = $request->file_name;
        $doc->file = $path;
        $doc->type = $type;
        $doc->save();

        return response()->json([
            'status' => 200,
            'message' => 'upload successfully'
        ]);
    }

   public function deleteUserDoc(Request $request)
{
    $user = Auth::guard('api')->user();

    if (!$user) {
        return response()->json([
            'status' => 401,
            'message' => 'Unauthorized',
        ]);
    }

    $request->validate([
        'file_id' => 'required|integer',
    ]);

    $doc = UserDoc::where('id', $request->file_id)
        ->where('user_id', $user->id)
        ->first();

    if (!$doc) {
        return response()->json([
            'status' => 404,
            'message' => 'Document not found',
        ]);
    }

    if ($doc->file && Storage::disk('public')->exists($doc->file)) {
        Storage::disk('public')->delete($doc->file);
    }

    $doc->delete();

    return response()->json([
        'status' => 200,
        'message' => 'Document deleted successfully',
    ]);
}

    private function calculateProfileCompletion($profile, $user) {
        $total = 0;
        $filled = 0;

        // Base user fields
        $total++;
        if (!empty($user->first_name)) $filled++;
        $total++;
        if (!empty($user->last_name)) $filled++;

        // Base profile fields
        $total++;
        if (!empty($profile->dob)) $filled++;
        $total++;
        if (!empty($profile->age)) $filled++;
        $total++;
        if (!empty($profile->gender)) $filled++;
        $total++;
        if (!empty($profile->occupation)) $filled++;
        $total++;
        if (!empty($profile->marital_status)) $filled++;

        // Child count conditional on marital status
        if (strtolower($profile->marital_status) == 'married') {
            $total++;
            if (!empty($profile->child_count)) $filled++;
        }

        $total++;
        if (!empty($profile->religion)) $filled++;
        $total++;
        if (!empty($profile->location)) $filled++;
        $total++;
        if (!empty($profile->citizenship)) $filled++;

        // Past Medical Status and type conditional
        $total++;
        if (!empty($profile->past_medical_status)) {
            $filled++;
            if (strtolower($profile->past_medical_status) == 'yes') {
                $total++;
                if (!empty($profile->past_medical_history_type)) $filled++;
            }
        }

        // Current Medical Status and type conditional
        $total++;
        if (!empty($profile->current_medical_status)) {
            $filled++;
            if (strtolower($profile->current_medical_status) == 'yes') {
                $total++;
                if (!empty($profile->current_medical_history_type)) $filled++;
            }
        }

        // Past Surgical Status and type conditional
        $total++;
        if (!empty($profile->past_sugar_status)) {
            $filled++;
            if (strtolower($profile->past_sugar_status) == 'yes') {
                $total++;
                if (!empty($profile->past_sugar_history)) $filled++;
            }
        }

        // Allergies conditional
        $total++;
        if (!empty($profile->allergies_to)) {
            $filled++;
            if (strtolower($profile->allergies_to) == 'food' || strtolower($profile->allergies_to) == 'others' || strtolower($profile->allergies_to) == 'yes') {
                $total++;
                if (!empty($profile->how_cause_allergies)) $filled++;
            }
        }

        // Hospitalization conditional
        $total++;
        if (!empty($profile->previous_hospitalization)) {
            $filled++;
            if (strtolower($profile->previous_hospitalization) == 'yes') {
                $total++;
                if (!empty($profile->previous_hospitalization_location)) $filled++;
            }
        }

        $total++;
        if (!empty($profile->blood_group)) $filled++;
        $total++;
        if (!empty($profile->height)) $filled++;
        $total++;
        if (!empty($profile->weight)) $filled++;
        $total++;
        if (!empty($profile->medical_conditions)) $filled++;

        // Father fields conditional
        $total++;
        if (!empty($profile->father_name)) $filled++;
        $total++;
        if (!empty($profile->father_alive_status)) $filled++;
        
        $total++;
        if (!empty($profile->father_any_health_issue)) {
            $filled++;
            if (strtolower($profile->father_any_health_issue) == 'yes') {
                $total++;
                if (!empty($profile->father_health_issue)) $filled++;
            }
        }
        
        $total++;
        if (!empty($profile->father_heart_patient)) {
            $filled++;
            if (strtolower($profile->father_heart_patient) == 'yes') {
                $total++;
                if (!empty($profile->father_heart_issue)) $filled++;
            }
        }

        // Mother fields conditional
        $total++;
        if (!empty($profile->mother_name)) $filled++;
        $total++;
        if (!empty($profile->mother_alive_status)) $filled++;
        
        $total++;
        if (!empty($profile->mother_any_health_issue)) {
            $filled++;
            if (strtolower($profile->mother_any_health_issue) == 'yes') {
                $total++;
                if (!empty($profile->mother_health_issue)) $filled++;
            }
        }
        
        $total++;
        if (!empty($profile->mother_heart_patient)) {
            $filled++;
            if (strtolower($profile->mother_heart_patient) == 'yes') {
                $total++;
                if (!empty($profile->mother_heart_issue)) $filled++;
            }
        }

        // Sibling fields conditional
        $total++;
        if (!empty($profile->sibling_count)) {
            $filled++;
            $count = intval($profile->sibling_count);
            if ($count == 1) {
                $total++;
                if (!empty($profile->sibling_type)) $filled++;
            } elseif ($count >= 2) {
                $total++;
                if (!empty($profile->brother_count)) $filled++;
                $total++;
                if (!empty($profile->sister_count)) $filled++;
                $total++;
                if (!empty($profile->any_siblings_passed_away)) $filled++;
            }
        }

        $total++;
        if (!empty($profile->family_disease)) $filled++;

        // Occupation & Social
        $total++;
        if (!empty($profile->working_history)) $filled++;
        $total++;
        if (!empty($profile->smoke)) $filled++;
        $total++;
        if (!empty($profile->other_drug)) $filled++;
        
        $total++;
        if (!empty($profile->alcohol)) {
            $filled++;
            if (strtolower($profile->alcohol) == 'yes') {
                $total++;
                if (!empty($profile->often_drink)) $filled++;
            }
        }

        if (strtolower($profile->marital_status) == 'married') {
            $total++;
            if (!empty($profile->childrens_count)) {
                $filled++;
                if (intval($profile->childrens_count) == 0) {
                    $total++;
                    if (!empty($profile->since_married)) $filled++;
                }
            }
        }

        $total++;
        if (!empty($profile->partner_active)) {
            $filled++;
            if (strtolower($profile->partner_active) == 'yes') {
                $total++;
                if (!empty($profile->first_active_age)) $filled++;
                $total++;
                if (!empty($profile->partners)) {
                    $filled++;
                    if (intval($profile->partners) != 1) {
                        $total++;
                        if (!empty($profile->protection)) $filled++;
                    }
                }
            }
        }

        return $total > 0 ? intval(round(($filled / $total) * 100)) : 0;
    }
}
