<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostLog;
use Illuminate\Http\Request;

class PostController extends Controller {


    public function index(Request $request) {
        $user = $request->user();
        if ($user->role === 'author') {
            return Post::where('user_id', $user->id)->get();
        }
        return Post::all();
    }


    public function store(Request $request) {
        $post = Post::create([
        'user_id' => $request->user()->id,
        'title' => $request->title,
        'body' => $request->body
        ]);
        PostLog::create(['post_id' => $post->id,'action' => 'Post created']);
        return $post;
    }


    public function approve(Request $request, $id) {
        $post = Post::findOrFail($id);
        $post->update([
        'status' => 'approved',
        'approved_by' => $request->user()->id,
        'rejected_reason' => null
        ]);
        PostLog::create(['post_id' => $post->id,'action' => 'Post approved']);
        return $post;
    }


    public function reject(Request $request, $id) {
        $post = Post::findOrFail($id);
        $post->update([
        'status' => 'rejected',
        'rejected_reason' => $request->reason
        ]);
        PostLog::create(['post_id' => $post->id,'action' => 'Post rejected']);
        return $post;
    }


    public function destroy(Request $request, $id) {
        try {
            $post = Post::find($id);
            if($post){
                $post->delete();
                return response()->json(['status' => true, "message" => "The Post has been deleted successfully."]);

            }else{
                return response()->json(['status' => false, "message" => "No Posts Available with following id : ".$id]);
            }
        } catch (\Throwable $th) {
            return response()->json(['status' => false, "message" => "Internal server error : ".$th->getMessage()]);
        }
    }
}
