<?php

namespace App\Http\Controllers;

use App\Http\Requests\ParseResumeRequest;
use App\ResumeParserService;

class ResumeParserController extends Controller
{

    protected  $resumeParserService;

    public function __construct(ResumeParserService $resumeParserService)
    {
        $this->resumeParserService = $resumeParserService;
    }
    public function parse_resume(ParseResumeRequest $request)
    {   
        return $this->resumeParserService->parse_resume_service($request);
    }
}
