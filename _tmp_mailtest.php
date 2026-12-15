<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

config(['mail.default' => 'log']);
app()->forgetInstance('mail.manager');
app()->forgetInstance('mailer');

$log = storage_path('logs/laravel.log');
$before = file_exists($log) ? filesize($log) : 0;

function tail_since($path, $pos) {
    $s = file_exists($path) ? filesize($path) : 0;
    if ($s <= $pos) return '';
    $fh = fopen($path, 'r');
    fseek($fh, $pos);
    $d = fread($fh, $s - $pos);
    fclose($fh);
    return $d;
}

// CONTACT
$contactReq = Request::create('/contact', 'POST', [
    'name' => 'Test Local',
    'email' => 'testlocal@example.com',
    'phone' => '97000000',
    'subject' => 'Test local contact',
    'message' => 'Message de test local pour verifier le routage mail.',
]);
$contactReq->setLaravelSession(app('session')->driver());
$contactReq->headers->set('Accept', 'text/html');
$response = app()->handle($contactReq);
echo "CONTACT_STATUS=" . $response->getStatusCode() . "\n";
$contactLog = tail_since($log, $before);
$before = file_exists($log) ? filesize($log) : 0;
preg_match_all('/To:.*|Cc:.*|Subject:.*Contact.*/i', $contactLog, $m);
echo "CONTACT_MAIL_LINES=" . implode(' || ', array_map('trim',$m[0])) . "\n";

// FORMATION REGISTRATION
$formation = \App\Models\Formation::where('status','publie')->first();
if ($formation) {
    $regReq = Request::create('/formations/'.$formation->slug.'/inscription', 'POST', [
        'name' => 'Test',
        'prenoms' => 'Local',
        'email' => 'candidat.test@example.com',
        'phone' => '97000000',
        'payment_method' => 'moov',
        'payment_reference' => 'TESTLOCAL123',
    ]);
    $regReq->setLaravelSession(app('session')->driver());
    $regReq->headers->set('Accept', 'text/html');
    $resp2 = app()->handle($regReq);
    echo "FORMATION_STATUS=" . $resp2->getStatusCode() . " FORMATION=" . $formation->slug . "\n";
    $regLog = tail_since($log, $before);
    preg_match_all('/To:.*|Cc:.*|Subject:.*/i', $regLog, $m2);
    $lines = array_values(array_filter(array_map('trim',$m2[0]), fn($l)=>$l!=='')); 
    echo "FORMATION_MAIL_LINES=" . implode(' || ', array_slice($lines,0,10)) . "\n";
} else {
    echo "NO_FORMATION\n";
}
