<?php

namespace App\Controllers;

use App\Models\SurveyModel;
use App\Models\QuestionModel;
use App\Models\OptionModel;

class Survey extends BaseController
{
    public function view($slug)
    {
        $surveyModel = new SurveyModel();
        $questionModel = new QuestionModel();
        $optionModel = new OptionModel();

        // 1. Get survey
        $survey = $surveyModel->where('slug', $slug)->first();

        if (!$survey) {
            return "Survey not found";
        }

        // 2. Get questions
        $questions = $questionModel->where('survey_id', $survey['id'])->findAll();

        // 3. Attach options
        foreach ($questions as &$q) {
            $q['options'] = $optionModel->where('question_id', $q['id'])->findAll();
        }

        // DEBUG SAFE VIEW
        return view('survey/view', [
            'survey' => $survey,
            'questions' => $questions
        ]);
    }
    public function submit($surveyId)
{
    $responseModel = new \App\Models\ResponseModel();

    $data = $this->request->getPost();

    // remove submit button if exists
    unset($data['submit']);

    $responseModel->insert([
        'survey_id' => $surveyId,
        'answers' => json_encode($data)
    ]);

    return "Response submitted successfully!";
}
}