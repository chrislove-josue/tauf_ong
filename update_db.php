<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Setting;

$settings = [
    'president_name' => 'Président de l’ONG TAUF',
    'president_message' => "Chers jeunes, chers partenaires,\n\nL'ONG TAUF croit en votre potentiel. Les sciences et les mathématiques ne sont pas réservées à une élite : elles sont un langage universel, une clé pour comprendre le monde et pour agir sur lui. C'est cette conviction qui guide notre action au quotidien.\n\nQue vous soyez élève, étudiant, enseignant ou porteur de projet, je vous encourage à cultiver la curiosité, l'effort et le goût d'apprendre. Chaque pas compte. Chaque question posée est un progrès. Avec nos programmes — la Dictée PGL Bénin, le Test TAUF, nos formations — nous sommes à vos côtés pour vous accompagner, vous valoriser et vous ouvrir de nouvelles perspectives.\n\nEnsemble, faisons des sciences et des mathématiques une force accessible à tous, au service du Bénin et de son avenir.\n\nBien à vous,\nLe Président de l'ONG TAUF",
];

foreach ($settings as $key => $value) {
    Setting::updateOrCreate(['key' => $key], ['value' => $value]);
}
Setting::flush();

// also re-run seeder settings() to sync all keys (idempotent updateOrCreate)
$seeder = new Database\Seeders\DatabaseSeeder();
$ref = new ReflectionClass($seeder);
$m = $ref->getMethod('settings');
$m->setAccessible(true);
$m->invoke($seeder);

echo "done\n";
