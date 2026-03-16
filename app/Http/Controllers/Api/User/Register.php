<?php


namespace App\Http\Controllers\Api\User;

use App\Http\Requests\Front\UserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\DeviceToken;

trait Register
{
	/**
	 * Register a new user account.
	 *
	 * @param UserRequest $request
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function register(UserRequest $request): \Illuminate\Http\JsonResponse
	{
		// Conditions to Verify User's Email or Phone
		$emailVerificationRequired = config('settings.mail.email_verification') == '1' && $request->filled('email');
		$phoneVerificationRequired = config('settings.sms.phone_verification') == '1' && $request->filled('phone');
		
		// New User
		$user = new User();
		$input = $request->only($user->getFillable());
		foreach ($input as $key => $value) {
			if ($request->has($key)) {
				$user->{$key} = $value;
			}
		}

		
		if ($request->filled('password')) {
			if (isset($input['password'])) {
				$user->password = Hash::make($input['password']);
			}
		}
		
		if ($request->anyFilled(['email', 'phone'])) {
			$user->email_verified_at = now();
			$user->phone_verified_at = now();
			
			// Email verification key generation
			if ($emailVerificationRequired) {
				$user->email_token = md5(microtime() . mt_rand());
				$user->email_verified_at = null;
			}
			
			// Mobile activation key generation
			if ($phoneVerificationRequired) {
				$user->phone_token = mt_rand(100000, 999999);
				$user->phone_verified_at = null;
			}
            // bilal change
//            $user->phone = '+'.$request->input('phone_country').$request->input('phone');
//            $user->phone_national = substr($request->input('phone'), 0, 4) . ' ' . substr($request->input('phone'), 4);

            // bilal end
		}
		
		// Save
		$user->save();
        $deviceInfo = $request->all();

        if(isset($deviceInfo['device_token']) && !empty($deviceInfo['device_token'])) {
            DeviceToken::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'device_token' => $deviceInfo['device_token']
                ],
                [
                    'device_type' => $deviceInfo['device_type'],
                    'app_version' => $deviceInfo['app_version'] ?? null,
                    'device_name' => $deviceInfo['device_name'] ?? null,
                ]
            );
//            DeviceToken::create([
//                'user_id' => $user->id,
//                'device_token' => $deviceInfo['device_token'],
//                'device_type' => $deviceInfo['device_type'],
//                'app_version' => $deviceInfo['app_version'] ?? null,
//                'device_name' => $deviceInfo['device_name'] ?? null,
//            ]);

        }

        $userResource = (new UserResource($user))->toArray($request);
        $userResource['phone'] = $user->phone;
        $userResource['email'] = $user->email;


        $data = [
			'success' => true,
			'message' => t('your_account_has_been_created'),
			'result'  => $userResource,
		];
		
		$extra = [];
		
		// Send Verification Link or Code
		if ($emailVerificationRequired || $phoneVerificationRequired) {
			
			// Email
			if ($emailVerificationRequired) {
				// Send Verification Link by Email
				$extra['sendEmailVerification'] = $this->sendEmailVerification($user);
				if (
					array_key_exists('success', $extra['sendEmailVerification'])
					&& array_key_exists('message', $extra['sendEmailVerification'])
					&& !$extra['sendEmailVerification']['success']
				) {
					$extra['mail']['success'] = $extra['sendEmailVerification']['success'];
					$extra['mail']['message'] = $extra['sendEmailVerification']['message'];
				}
			}
			
			// Phone
			if ($phoneVerificationRequired) {
				// Send Verification Code by SMS
				$extra['sendPhoneVerification'] = $this->sendPhoneVerification($user);
				if (
					array_key_exists('success', $extra['sendPhoneVerification'])
					&& array_key_exists('message', $extra['sendPhoneVerification'])
					&& !$extra['sendPhoneVerification']['success']
				) {
					$extra['mail']['success'] = $extra['sendPhoneVerification']['success'];
					$extra['mail']['message'] = $extra['sendPhoneVerification']['message'];
				}
			}
			
			// Once Verification Notification is sent (containing Link or Code),
			// Send Confirmation Notification, when user clicks on the Verification Link or enters the Verification Code.
			// Done in the "app/Observers/UserObserver.php" file.
			
		} else {
			
			// Redirect to the user area If Email or Phone verification is not required
			if (auth()->loginUsingId($user->id)) {
				// Create the API access token
				$deviceName = $request->input('device_name', 'Desktop Web');
				$token = $user->createToken($deviceName);
				
				$extra['authToken'] = $token->plainTextToken;
				$extra['tokenType'] = 'Bearer';
			}
			
		}

        $deviceName = $request->input('device_name', 'Desktop Web');
        $token = $user->createToken($deviceName);

        $extra['authToken'] = $token->plainTextToken;
        $extra['tokenType'] = 'Bearer';
		
		$data['extra'] = $extra;
		
		return apiResponse()->json($data);
	}
}
