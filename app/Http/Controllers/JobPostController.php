<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\JobPostService;
use App\Http\Requests\StoreJobPostRequest;
use App\Http\Requests\UpdateJobPostRequest;
use App\Models\JobPost;

class JobPostController extends Controller
{
    public function __construct(protected JobPostService $jobPostService){}
    public function store(StoreJobPostRequest $request) {
        $data = $request->validated();
        $user = $request->user();
        $result = $this->jobPostService->store($data,$user);

        return response()->json([
            'message' => 'Job post created successfully',
            'result' => $result,
        ],201);
    }

    public function index(Request $request){
        $filters = $request->only(['job_type', 'work_mode']);
        $result = $this->jobPostService->index($filters);
        return response()->json([
            'job posts' => $result
        ], 200);
    }

    public function show(JobPost $jobPost){
        $jobPost->load(['employerProfile', 'skills']);

        return response()->json(['job post'=>$jobPost], 200);
    }

    public function update(UpdateJobPostRequest $request, JobPost $jobPost)
    {
        $data = $request->validated();
        $result = $this->jobPostService->update($data, $jobPost);
        return  response()->json([
            'message' => 'job post updated successfully',
            'job post' => $result
        ], 200);
    }


    public function destroy(JobPost $jobPost)
    {
        $this->authorize('delete', $jobPost);
        $this->jobPostService->destroy($jobPost);
        return response()->json([
            'message' => 'job post deleted successfully',
        ], 200);
    }
}
