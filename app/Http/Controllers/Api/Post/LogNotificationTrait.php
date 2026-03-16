<?php
namespace App\Http\Controllers\Api\Post;
use App\Mail\AdPostOnBehalf;
use App\Mail\PaymentVerificationEmail;
use App\Models\Post;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

trait LogNotificationTrait
{
    public function lodAndNotification($id)
    {
        try{
                
            $post = \DB::table('posts')->where('id', $id)->first();
            $authUser = auth('sanctum')->user();
            if ($post) {
                $title = $post->title ?? '';
            
                // Simulate your accessor logic here
                $value = stripNonAsciiAndExtendedChars($title);
                $value = slugify($value);
            
                $bannedSlugs = regexSimilarRoutesPrefixes();
                foreach ($bannedSlugs as $bannedSlug) {
                    if (str_starts_with($value, $bannedSlug)) {
                        $value = '~' . $value;
                        break;
                    }
                }
            
                $post->slug = $value;
            }
            

                if($post){
                    $this->emailNotification($post,$authUser);
                    $this->postLog($post,'true',$authUser);
                }else{
                    // Log
            activity('Post Ad on Behalf')
            ->event('error')
            ->withProperties([
                'message' => "post id not found id is=".$id
            ])
            ->log("Post Ad on Behalf");
                }
            
        } catch (\Exception $e) {
            // Log
            activity('Post Ad on Behalf')
                ->event('error')
                ->withProperties([
                    'message' => $e->getMessage()
                ])
                ->log("Post Ad on Behalf");
        }
        
    }
    public function emailNotification($post,$authUser)
    {
        try {
            $url = @$post->slug.'/'.$post->id;
            $nextUrl = url($url);
            $email = $post->user->email;
            $data['title'] = $post->title;
            $data['agent_name'] = $authUser->name;
            $data['date'] = $post->created_at;
            $data['url'] = $nextUrl;
            Mail::to($email)->send(new AdPostOnBehalf($data, 'Ad Posted on Your Behalf by Support Team'));
        } catch (\Exception $e) {
            // Log
            activity('Post Ad on Behalf')
                ->event('error')
                ->withProperties([
                    'message' => $e->getMessage()
                ])
                ->log("Post Ad on Behalf");
        }
    }
    public function postLog($post,$status,$authUser)
    {
        $url = $post->slug.'/'.$post->id;
        $nextUrl = url($url);

        $message = date("d-M-Y h:i:s a ") . ' Agent ID (  ' . @$authUser->id . ' ) Agent Name ( ' . @$authUser->name . ' ) Target User ID ( ' . @$post->user_id . ' ) Ad ID ( ' . @$post->id . ' ) Status('.$status.') Preview Url('.$nextUrl.') From IP Address: ' . @request()->getClientIp();
        // Log
        activity('Post Ad on Behalf')
            ->event('Post Ad on Behalf')
            ->withProperties([
                'message' => $message
            ])
            ->log("Post Ad on Behalf");
    }
}