<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

//CRUD = Create, Read, Update, Delete
class PostController extends Controller
{
    public function index()
    {
       // Select * from posts;

    //    $posts = Post::all();
    $posts = Post::with('user')->get(); // Eager load the user relationship
       return response()->json($posts);
    }

    public function store(Request $request)
    {
        // insert into posts (title, body, user_id) values (...)
        $inputs = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'user_id' => 'required|exists:users,id',
        ]);

        $post = Post::create($inputs);
        if (!$post) {
            return response()->json(['message' => 'Post creation failed'], 500);
        }
        return response()->json(['Liste des posts',$post], 201);
    }


    public function show($id)
    {
        // Select * from posts where id = $id;
        $post = Post::with('user')->find($id); // Eager load the user relationship
        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }
        return response()->json($post);
    }

    public function update(Request $request, $id)
    {
        //update posts set ... where id = $id;
        $post = Post::find($id);
        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }
        $inputs = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'body' => 'sometimes|required|string',
        ]);

        $post->update($inputs);

        return response()->json(['Post Modifié avec succés', $post]);

    }

    public function destroy($id)
    {
        // delete from posts where id = $id;
        $post = Post::find($id);
        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        $post->delete();

        return response()->json(['Post supprimé avec succés']);
    }
}
