<?php

namespace App\Controllers;

use App\Models\SurveyModel;
use App\Models\QuestionModel;
use App\Models\OptionModel;
use App\Models\ResponseModel;

class Admin extends BaseController
{
    // =========================
    // DASHBOARD
    // =========================
    public function dashboard()
    {
        $surveyModel = new SurveyModel();

        $data['surveys'] = $surveyModel->findAll();

        return view('admin/dashboard', $data);
    }


    // =========================
    // UPLOAD PAGE
    // =========================
    public function upload()
    {
        return view('admin/upload');
    }


    // =========================
    // PROCESS CSV UPLOAD
    // =========================
    public function processUpload()
    {
        $file = $this->request->getFile('csv_file');
        $title = $this->request->getPost('title');

        if (!$file || !$file->isValid()) {
            return "Invalid file upload";
        }

        $surveyModel = new SurveyModel();
        $questionModel = new QuestionModel();
        $optionModel = new OptionModel();

        // Create slug
        $slug = url_title($title, '-', true);

        // Insert survey
        $surveyId = $surveyModel->insert([
            'title' => $title,
            'slug' => $slug,
            'is_active' => 1
        ]);

        // Read CSV
        $handle = fopen($file->getTempName(), "r");

        // skip header
        fgetcsv($handle);

        while (($row = fgetcsv($handle)) !== false) {

            // row[0] = question
            // row[1] = correct answer
            // row[2+] = wrong options

            $questionId = $questionModel->insert([
                'survey_id' => $surveyId,
                'question_text' => $row[0],
                'correct_answer' => $row[1]
            ]);

            for ($i = 1; $i < count($row); $i++) {
                if (!empty($row[$i])) {
                    $optionModel->insert([
                        'question_id' => $questionId,
                        'option_text' => $row[$i]
                    ]);
                }
            }
        }

        fclose($handle);

        return "Survey uploaded successfully!";
    }


    // =========================
    // LIST SURVEYS
    // =========================
    public function surveys()
    {
        $surveyModel = new SurveyModel();

        $data['surveys'] = $surveyModel->findAll();

        return view('admin/surveys', $data);
    }


    // =========================
    // TOGGLE ACTIVE / INACTIVE
    // =========================
    public function toggle($id)
    {
        $surveyModel = new SurveyModel();

        $survey = $surveyModel->find($id);

        if (!$survey) {
            return "Survey not found";
        }

        $newStatus = $survey['is_active'] ? 0 : 1;

        $surveyModel->update($id, [
            'is_active' => $newStatus
        ]);

        return redirect()->to('/admin/surveys');
    }


    // =========================
    // VIEW RESPONSES (BASIC)
    // =========================
    public function responses($surveyId)
    {
        $responseModel = new ResponseModel();

        $data['responses'] = $responseModel
            ->where('survey_id', $surveyId)
            ->findAll();

        return view('admin/responses', $data);
    }


    // =========================
    // DOWNLOAD CSV (BASIC PLACEHOLDER)
    // =========================
    public function download($surveyId)
    {
        $responseModel = new ResponseModel();

        $responses = $responseModel->where('survey_id', $surveyId)->findAll();

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="responses.csv"');

        $output = fopen("php://output", "w");

        fputcsv($output, ['ID', 'Survey ID', 'Answers', 'Submitted At']);

        foreach ($responses as $r) {
            fputcsv($output, [
                $r['id'],
                $r['survey_id'],
                $r['answers'],
                $r['submitted_at']
            ]);
        }

        fclose($output);
        exit;
    }
}