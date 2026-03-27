<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Submission;
use App\Models\Committee;

$user = User::where('name', 'like', '%Laura%')->first();

if (!$user) {
    echo "USER_NOT_FOUND\n";
    exit;
}

echo "Testing for User: " . $user->name . " (ID: " . $user->id . ")\n";
echo "Role attribute: " . $user->role . "\n";

$committeeIds = $user->committees()->pluck('committees.id')->toArray();
$coordinatedIds = $user->coordinatedCommittees()->pluck('committees.id')->toArray();
$allMyCommittees = array_unique(array_merge($committeeIds, $coordinatedIds));

echo "Member of: " . implode(', ', $committeeIds) . "\n";
echo "Coordinated: " . implode(', ', $coordinatedIds) . "\n";

if (empty($allMyCommittees)) {
    echo "WARNING: User has no committees assigned.\n";
}

$query = Submission::query();

// Replicating the logic from SubmissionResource...
if (!$user->hasRole(['organizadora', 'admin']) && $user->role !== 'organizadora' && $user->role !== 'admin') {
    $query->where(function ($q) use ($user, $allMyCommittees) {
        $hasConditions = false;
        if ($user->hasRole(['alumno investigador', 'docente investigador', 'investigador']) || $user->role === 'investigador') {
            $q->where('user_id', $user->id);
            $hasConditions = true;
            echo "Condition: User is Investigador\n";
        }
        if (!empty($allMyCommittees)) {
            if ($hasConditions) {
                $q->orWhereIn('committee_id', $allMyCommittees);
            } else {
                $q->whereIn('committee_id', $allMyCommittees);
            }
            $hasConditions = true;
            echo "Condition: User is in Committees [" . implode(',', $allMyCommittees) . "]\n";
        }
        if (!$hasConditions) {
            $q->whereNull('id');
            echo "Condition: No permissions\n";
        }
    });
} else {
    echo "Condition: User is Organizer/Admin (seeing all)\n";
}

$count = $query->count();
echo "Visible Submissions Count: " . $count . "\n";

if ($count > 0) {
    $subs = $query->get(['id', 'titulo', 'committee_id', 'user_id']);
    foreach ($subs as $s) {
        echo "- ID: {$s->id} | Title: {$s->titulo} | Committee: {$s->committee_id} | Owner: {$s->user_id}\n";
    }
} else {
    echo "No submissions visible to this user.\n";
}
