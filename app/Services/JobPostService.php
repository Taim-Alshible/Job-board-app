<?php

namespace App\Services;
use App\Models\JobPost;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;

class JobPostService {
  public function store(array $data, User $user): JobPost
  {
    $job_post = DB::transaction(function () use ($data, $user){
    $job_post = JobPost::create([
      'title' => $data['title'],
      'description' => $data['description'],
      'job_type' => $data['job_type'],
      'work_mode' => $data['work_mode'],
      'location' => $data['location'] ?? null,
      'min_experience' => $data['min_experience'],
      'max_experience' => $data['max_experience'],
      'min_salary' => $data['min_salary'],
      'max_salary' => $data['max_salary'],
      'currency' => $data['currency'],
      'employer_profile_id' => $user->employerProfile->id,
    ]);
    $skills = $data['skills'];
    $job_post->skills()->sync($skills);

    return $job_post;
    });

    return $job_post;
  }

  public function index(array $filters): Collection
  {
    $jobPost = JobPost::query()->when($filters['job_type'] ?? null, function ($query, $jobType){
      $query->where('job_type', $jobType);
    })->when($filters['work_mode'] ?? null, function ($query, $workMode){
      $query->where('work_mode', $workMode);
    })->get();

    return $jobPost;
  }
}