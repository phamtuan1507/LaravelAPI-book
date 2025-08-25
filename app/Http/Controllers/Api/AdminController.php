<?php

  namespace App\Http\Controllers\Api;

  use App\Http\Controllers\Controller;
  use App\Models\User;
  use Illuminate\Http\Request;
  use Illuminate\Http\JsonResponse;

  class AdminController extends Controller
  {
      public function index(Request $request): JsonResponse
      {
          $user = $request->user();
          if ($user->role !== 'admin') {
              return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
          }

          $users = User::all();
          return response()->json(['status' => 'success', 'data' => $users]);
      }
  }
