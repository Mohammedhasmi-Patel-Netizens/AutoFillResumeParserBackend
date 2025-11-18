<?php

namespace App;

use Prism\Prism\Enums\Provider;
use Prism\Prism\Facades\Prism;
use Smalot\PdfParser\Parser as PdfParser;



class ResumeParserService
{
    public function parse_resume_service($request)
    {
       try{

         $file = $request->file('resume');
         $parser = new PdfParser();
         $pdf = $parser->parseFile($file->getRealPath());
         $text = $pdf->getText();

        $resumeText = mb_convert_encoding($text, 'UTF-8', 'auto');
         $resumeText = substr($resumeText, 0, 5000);


        $prompt = "
               You are a resume parser. Extract the candidate's information from the resume and return only valid JSON.

               Rules:
               - Split full name into first_name and last_name.
               - If last name is not clearly available, leave it blank.
               - Extract email, phone, city.
               - DOB: extract only if clearly written. Otherwise empty.
               - Gender: infer ONLY if explicitly mentioned (do not guess).
               - about_me: generate a short 2–3 line professional summary based on resume.

               Return ONLY this JSON structure:

               {
                  \"first_name\": \"\",
                  \"last_name\": \"\",
                  \"email\": \"\",
                  \"phone_number\": \"\",
                  \"city\": \"\",
                  \"dob\": \"\",
                  \"gender\": \"\",
                  \"about_me\": \"\"
               }

               Resume:
                  $resumeText
               ";

               $response = Prism::text()
                        ->using(Provider::Gemini,env('PRISM_DEFAULT_MODEL') ?? 'gemini-flash-latest')
                        ->withPrompt($prompt)
                        ->asText();


               $cleanData = trim($response->text);
               $cleanData = str_replace(["```json", "```"], "", $cleanData);

               $parsedData = json_decode($cleanData, true);

               if(!$parsedData){
                  return response()->json(['error' => 'Failed to parse resume data.'], 500);
               }

                return response()->json([
                     "success" => true,
                     "data" => $parsedData
                ]);

       }catch(\Exception $e){
          return response()->json(['error' => 'Failed to parse resume: ' . $e->getMessage()], 500);
       }
            
    }
}
