<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\User\AuthorResource;
use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::latest()->get();

        return AuthorResource::collection($authors);
    }

    public function show(Author $author): AuthorResource
    {
        return new AuthorResource($author);
    }
}