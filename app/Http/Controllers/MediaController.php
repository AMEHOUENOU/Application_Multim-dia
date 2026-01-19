<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaController extends Controller
{
  use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

public function showUploadForm()
{
    return view('upload');
}

public function processMedia(Request $request)
{
    $request->validate(['media' => 'required|file']);

    $path = $request->file('media')->store('public/uploads');
    $filename = basename($path);

    $wavPath = storage_path("app/public/converted/".pathinfo($filename, PATHINFO_FILENAME).".wav");

    // 🟦 Conversion audio avec FFmpeg
    $ffmpegCommand = [
        'ffmpeg',
        '-i', storage_path("app/public/uploads/$filename"),
        '-ar', '16000',
        '-ac', '1',
        $wavPath
    ];
    Process::fromShellCommandline(implode(' ', $ffmpegCommand))->mustRun();

    // 🟨 Transcription avec Vosk
    $pythonScript = base_path('python/asr_server.py'); // On le créera juste après
    $process = new Process(['python', $pythonScript, $wavPath]);
    $process->mustRun();

    $output = $process->getOutput();
    $transcriptPath = storage_path("app/public/transcripts/" . pathinfo($filename, PATHINFO_FILENAME) . ".txt");
    file_put_contents($transcriptPath, $output);

    return response()->download($transcriptPath);
}

  
}
