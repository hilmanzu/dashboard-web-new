<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {

        if($request->ajax()){
          return auth()->user()->notifications->map(function($item) {
            $item['elapsed_time'] = \App\Http\Helper\TimeHelper::time_elapsed($item['created_at']); //add new data
            return $item;
          });
        }

        
        $notification = auth()->user()->unreadNotifications;
        return view('notification.index', compact($notification));
    }

    public function openLink($id){
      $notification = auth()->user()->notifications->find($id);
      if(is_null($notification->read_at)){
        $notification->markAsRead();
      }

      return redirect($notification->data['link']);
    }

    public function markAsRead($id)
    {
        $notif = auth()->user()->notifications()->find($id);
        $notif->update(['read_at' => now()]);
        return response()->noContent();
    }

    public function markAsUnread($id)
    {
        $notif = auth()->user()->notifications()->find($id);
        $notif->update(['read_at' => null]);
        return response()->noContent();
    }

    public function markAllAsRead()
    {
        auth()->user()->unreadNotifications()->update(['read_at' => now()]);
        return response()->noContent();
    }

    public function markAllAsUnread()
    {
        auth()->user()->notifications()->update(['read_at' => null]);
        return response()->noContent();
    }
}
