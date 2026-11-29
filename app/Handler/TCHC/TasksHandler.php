<?php

namespace App\Handler\TCHC;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\DTO\TCHC\TaskDTO;

class TasksHandler
{
    public function createSmallTask(TaskDTO $dto)
    {
        return DB::update('INSERT INTO table_congvan_smalltasks(id_department, id_user_to, id_cong_van_den, content, deadline, status, created_at, updated_at) VALUES(?, ?, ?, ?, ?, ?, ?, ?)', [
            $dto->id_department,
            $dto->id_user_to,
            $dto->id_cong_van_den,
            $dto->content,
            $dto->deadline,
            $dto->status,
            Carbon::now(),
            Carbon::now(),
        ]);
    }

    public function updateTaskStatus($taskId, $status)
    {
        $task = \App\Entity\SmallTask::query()->find($taskId);

        if ($task) {
            $task->status = $status;
            $task->save();
        }
    }

    public function createReport($taskId, $summary)
    {
        $report = new \App\Entity\Report();
        $report->id_task = $taskId;
        $report->summary = $summary;
        $report->save();

        return $report;
    }

    public function createReportFile($reportId, $filename)
    {
        $file = new \App\Entity\ReportFile();
        $file->id_report = $reportId;
        $file->filename = $filename;
        $file->save();

        return $file;
    }

    public function getTaskById($taskId)
    {
        return \App\Entity\SmallTask::query()->find($taskId);
    }
}
