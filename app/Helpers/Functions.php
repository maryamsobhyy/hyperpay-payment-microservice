<?php

use App\Models\Lookup;
use App\Models\Mission;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Get path
function get_path($path)
{
    return base_path() . '/' . config('vars.public') . '/' . $path;
}

// Get str_well
function str_well($value)
{
    return ucfirst(str_replace('_', ' ', $value));
}

// Custom Date
function custom_date($date)
{
    return date('d-m-Y, g:i:s a', strtotime($date));
}

// Human Date
function human_date($date)
{
//    $editDate = str_replace('-0001-11-30', '2016-11-30', $date);
    return Carbon\Carbon::createFromTimeStamp(strtotime($date))->diffForHumans();
}

// Default language
function assets_url($uri, $default_path = 'assets_dashboard')
{
    return url($default_path . DIRECTORY_SEPARATOR . $uri);
}

function assets_web($uri, $default_path = 'web_assets')
{
    return url($default_path . DIRECTORY_SEPARATOR . $uri);
}

// Current User
function current_user()
{
}

// get user id
function getCurrentUserId()
{
    if (isset(request()->user)) {
        return auth()->user()->id;
    } else {
        return auth()->user()->id;
    }
}

if (!function_exists('generateRandomCode')) {
    function generateRandomCode($digits, $id = null)
    {
        $i = 0; //counter
        $value = $id; //our default pin is the order id .
        while ($i < $digits - intval(strlen($id))) {
            //generate a random number between 0 and 9.
            $value .= mt_rand(0, 9);
            $i++;
        }
        return $value;

    }
}


if (!function_exists('recentNotifications')) {
        function recentNotifications()
        {

            $data = [];

            if (auth()->check()) {
                $auth = auth()->user();

                $notifications = $auth->notifications()
                                      ->where('read_at', null)
                                      ->whereJsonContains('data->channel', "web")
                                      ->orderBy('created_at', 'desc')
                                      ->take(10)->get();

                foreach ($notifications as $index => $notification) {

                    $messageData = notificationMessage($notification);

                    $data[$index]['notification'] = $notification;
    //                $data[$index]['senderImg'] = notificationSenderImg($notification);
                    $data[$index]['title'] = isset($messageData['title']) ? $messageData['title'] : '';
                    $data[$index]['content'] = isset($messageData['content']) ? $messageData['content'] : '';;
                }
            }
    //        dd($data);
            return $data;
    //        $auth = auth()->user();
    //
    //        $notifications = $auth->notifications()->whereJsonContains('data->channel', "admin")->orderBy('created_at','desc')->orderBy('id', 'desc')->take(3)->get();
    ////        dd($notifications);
    ////        ->where('channel_id', 2)->where('read_at', null)
    //        return $notifications;
        }
}

if (!function_exists('notificationMessage')) {
    function notificationMessage($notification)
    {
        $data = [
            'title' => '',
            'content' => '',
        ];


        if (!isset($notification->data['key'])) {
            return $data;
        }

        $message = \App\Models\NotificationMessage::where('key', $notification->data['key'])->first();


        if ($message) {

            $data['title'] = $message->title;
            $data['content'] = $message->content;
        }

        return $data;
    }
};


// Get User Avatar
function get_user_avatar($user)
{
    if ($user->avatar == '') {
        $url = assets_url('images/profile-1.jpg');
    } else {


        $url = $user->image;
    }

    return $url;
}

// Default language
function lang()
{
    return app()->getLocale();
}

// Set Translation
function setAttributesTrans($attributes = [])
{
    $data = [];
    foreach ($attributes as $attribute) {
        foreach (langs() as $lang) {
            $data[$attribute][$lang] = request()->input($attribute . '_' . $lang);
        }

        if (!isset($data[$attribute]['en'])) {
            $data[$attribute]['en'] = request()->input($attribute . '_' . 'ar');
        }

        // Solve Arabic Problem
        $data[$attribute]['json'] = json_encode($data[$attribute], JSON_UNESCAPED_UNICODE);
    }

    return $data;
}

// Get Translation
function getTrans($json, $lang)
{
    if (!empty($json)) {
        $data = json_decode($json, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            if (isset($data[$lang])) {
                return $data[$lang];
            } else {
                return $data['ar'];
            }
        } else {
            return $json;
        }
    } else {
        return '-';
    }
}

// Get lookup
function lookup($by, $value)
{
    $results = null;
    $by_array = ['id', 'uuid', 'key', 'name', 'parent_id'];
    if (in_array($by, $by_array)) {
        $results = \App\Models\Lookup::where($by, $value)->where('is_active', 1)->first();
    }

    return $results;
}

// Get lookups
function lookups($key , $flag = null)
{
     $lookup = \App\Models\Lookup::where('name', $key)->where('is_active', 1)->first();
    if ($lookup) {
        if ($flag != null) {

            return \App\Models\Lookup::where('parent_id', $lookup->id)->where('is_active', 1)->where('flag', $flag)->get();
        } else {

            return \App\Models\Lookup::where('parent_id', $lookup->id)->where('is_active', 1)->get();
        }
    } else {
        return null;
    }
}

// System languages
function langs($get = null)
{
    $languages = [];

    foreach (lookups('languages') as $language) {
        if (is_null($get)) {
            $languages[] = $language->name;
        } elseif ($get == 'display_name') {
            $languages[] = getTrans($language->display_name, lang());
        }
    }

    return $languages;
}

// Upload files
function upload_file($type, $file, $path, $driver)
{
    $results = [
        'status' => false,
        'filename' => null,
        'message' => null,
    ];

    $extention = strtolower($file->getClientOriginalExtension());
    $name = strtolower($file->getClientOriginalName());

    // Extensions Arrays
    $image_ext = ['jpeg', 'jpg', 'png', 'gif'];
    $text_ext = ['txt', 'doc', 'pdf'];
    $image_and_text = ['jpeg', 'pdf', 'jpg', 'png', 'gif'];
    $video_ext = ['mp4'];

    if ($type == 'image') {
        $validExtentions = $image_ext;
    } elseif ($type == 'text') {
        $validExtentions = $text_ext;
    } elseif ($type == 'video') {
        $validExtentions = $video_ext;
    } elseif ($type == 'image_and_text') {
        $validExtentions = $image_and_text;
    } elseif ($type == 'image_and_video') {
        $validExtentions = $image_ext + $video_ext;
    }

    if (in_array($extention, $validExtentions)) {
        $filename = time() . rand(1000, 9999) . '.' . $extention;
        $destinationPath = get_path($path);

        if ($driver == 'public') {
            $upload = $file->move($destinationPath, $filename);
        } elseif ($driver == 's3') {
            $upload = $file->storeAs($path, $filename, 's3');
        }

        if ($upload) {
            // File Uploaded
            $results['status'] = true;
            $results['filename'] = $filename;
            $results['message'] = trans('message.Uploaded_Successfully');

            return $results;
        } else {
            // Error Uploading
            $results['message'] = trans('message.Error_Uploading');

            return $results;
        }
    } else {
        // File not valid
        $results['message'] = trans('message.File_not_valid');

        return $results;
    }
}

if (!function_exists('apiResponse')) {
    function apiResponse($status, $msg, $data = null, $force_data = false, $per_page = null)
    {
        if (!$data && !$force_data) {

            return response()->json(['status' => (integer)$status, 'msg' => $msg,], (integer)$status);

//            return [
//                'status' => $status, 'msg' => $msg,
//            ];
        } else {

            return
                response()->json(
                    [
                        'status' => (integer)$status,
                        'msg' => $msg,
                        'data' => $per_page ? manual_pagination($data, $per_page ?? $per_page) : $data

                    ], (integer)$status);


//            return [
//                'status' => $status,
//                'msg' => $msg,
//                'data' => $per_page ? manual_pagination($data, $per_page ?? $per_page) : $data
//            ];
        }
    }
};
if (!function_exists('manual_pagination')) {
    function manual_pagination($items, $perPage = 5, $page = null)
    {
        $pageName = 'page';
        $page = $page ?: (Paginator::resolveCurrentPage($pageName) ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            ceil($items->count() / $perPage),
            $perPage,
            $page,
            [
                'path' => Paginator::resolveCurrentPath(),
                'pageName' => $pageName,
            ]
        );
    }


//    function uploadTenantFile($requested_file)
//    {
//        $file_name = time() . '.' . $requested_file->getClientOriginalExtension();
//        $requested_file->move(public_path('images/tenants' . tenant('id')), $file_name);
//        return $file_name ;
//    }


}
function getSupportStatusModel($status)
{
    if ($status == 'pending') {
        $status_model = new stdClass();
        $status_model->status = trans('messages.' . $status);
        $status_model->status_key =  $status;
        $status_model->background_color = "#E8FCE6";
        $status_model->font_color = "#74C36D";
    } elseif ($status == 'open') {
        $status_model = new stdClass();
        $status_model->status = trans('messages.' . $status);
        $status_model->status_key =  $status;
        $status_model->background_color = "#E8FCE6";
        $status_model->font_color = "#74C36D";
    } elseif ($status == 'closed') {
        $status_model = new stdClass();
        $status_model->status = trans('messages.' . $status);
        $status_model->status_key =  $status;
        $status_model->background_color = "#FFEBEB";
        $status_model->font_color = "#D8403F";
    } else {
        $status_model = new stdClass();
        $status_model->status = trans('messages.' . $status);
        $status_model->status_key = $status;
        $status_model->background_color = "#E8FCE6";
        $status_model->font_color = "#74C36D";
    }
    return $status_model;
}

function checkLinkType($url)
{
    // Get the file extension from the URL
    $extension = pathinfo($url, PATHINFO_EXTENSION);

    // List of common image file extensions
    $imageExtensions = ['jpg', 'jpeg', 'png', 'gif'];

    // List of common video file extensions
    $videoExtensions = ['mp4', 'avi', 'mkv', 'mov'];

    // Check if the extension is in the list of image extensions
    if (in_array(strtolower($extension), $imageExtensions)) {
        return 'image';
    }

    // Check if the extension is in the list of video extensions
    if (in_array(strtolower($extension), $videoExtensions)) {
        return 'video';
    }

    // If the file extension doesn't match, try to fetch the content type
    try {
        $response = Http::head($url);
        $contentType = $response->header('Content-Type');

        // Check if the content type indicates an image
        if (strpos($contentType, 'image') !== false) {
            return 'image';
        }

        // Check if the content type indicates a video
        if (strpos($contentType, 'video') !== false) {
            return 'video';
        }
    } catch (Exception $e) {
        // Handle any exceptions that may occur during the HTTP request
        return 'unknown';
    }

    // If no match is found, return 'unknown'
    return 'unknown';
}

function removeAdditionalMobile($mobile)
{
    $firstStringCharacter = substr($mobile, 0, 1);
    if ($firstStringCharacter == "+") {
        $mobile = substr($mobile, 0);
    }

    $mobile = str_replace(' ', '', $mobile);

    return $mobile;
}

function getNewMissionCode()
{

    $lastMission = Mission::orderByDesc('id')->first();

    if ($lastMission && $lastMission->code == 100) {

        $newNumber = $lastMission->code + 1;
        return $newNumber;
    } elseif (!$lastMission || $lastMission->code == null) {


        return 100;
    } elseif ($lastMission->code != 100) {

        $newNumber2 = $lastMission->code + 1;
        return $newNumber2;
    }


}


function uploadOciFile($dirname, $uploadedFiles = [])
{
    $httpClient = \Illuminate\Support\Facades\Http::withHeaders([
        'Cookie' => 'XSRF-TOKEN=your_xsrf_token; laravel_session=your_laravel_session'
    ]);


    // Loop through the uploaded files and attach them to the HTTP request
    foreach ($uploadedFiles as $uploadedFile) {

        if (is_array($uploadedFile)) {

            foreach ($uploadedFile as $file) {
                $httpClient = $httpClient->attach(
                    'file[]',
                    file_get_contents($file->getRealPath()),
                    $file->getClientOriginalName()
                );
            }


        } else {
            $httpClient = $httpClient->attach(
                'file[]',
                file_get_contents($uploadedFile->getRealPath()),
                $uploadedFile->getClientOriginalName()
            );
        }

    }


    $response = $httpClient->post(config('services.oracle.ociUploading'), [
        'dir_name' => $dirname,
        'oci_namespace' => config('services.oracle.namespace'),
        'oci_region' => config('services.oracle.region'),
        'oci_access_key' => config('services.oracle.access_key'),
        'oci_secret_key' => config('services.oracle.secret_key'),
        'oci_bucket' => config('services.oracle.bucket'),
    ]);

    $responseBody = $response->body();

    // Handle the response as needed
    return $responseBody;
}


function storeLookup($lookupUUid, $type)
{
    $landLordLookup = \DB::connection(env("DB_CONNECTION"))->table('lookups')->where('uuid', '=', $lookupUUid)->first();
    if (!$landLordLookup) {
        return false;
    }

    $tenantLookup = \DB::table('lookups')->where('name', '=', $landLordLookup->name)->first();

    if (isset($tenantLookup)) {
        return $tenantLookup->uuid;
    } else {

        // create a lookup


    }


}

function calculateUnreadMessagesCount($user, $mission)
{
    // Assuming $this->chatRoom is the relationship method in Mission model
    $chatRoom = $mission->chatRoom;

    if (!$chatRoom) {
        return 0;
    }

    // Assuming $chatRoom->messages is the relationship method in ChatRoom model
    $messages = $chatRoom->messages;

    // Calculate unread messages count
    $unreadCount = 0;

    foreach ($messages as $message) {
        // Assuming $message->readers is the relationship method in RoomMessage model
        $readers = $message->readers;

        // Check if the authenticated user has not read the message
        if (!$readers->contains('user_id', $user->id)) {
            $unreadCount++;
        }
    }

    return $unreadCount;
}

function customizePriority($mission)
{
    if ($mission->priority == 1) {
        $priority = new stdClass();
        $priority->status = trans('message.highPriority');
        $priority->font_color = "#FE4B2C";
        $priority->icon =assets_url('images/high.png');
    } elseif ($mission->priority == 2) {

        $priority = new stdClass();
        $priority->status = trans('message.mediumPriority');
        $priority->font_color = "#2EA024";
        $priority->icon = assets_url('images/med.png');

    } elseif ($mission->priority == 3) {

        $priority = new stdClass();
        $priority->status = trans('message.lowPriority');
        $priority->font_color = "#0E60FF";
        $priority->icon =assets_url('images/low.png');

    } else {
        return null;
    }
    return $priority;
}
