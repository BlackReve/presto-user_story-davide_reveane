<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    /**
     * Utenti e annunci di prova, così il sito non è vuoto quando lo si prova (e per la demo).
     * Password di tutti gli utenti: password
     * Revisore già pronto: revisore@presto.test
     */
    public function run(): void
    {
        // revisore già pronto (Pablo invece dovrà candidarsi da "Lavora con noi")
        $revisor = User::firstOrCreate(
            ['email' => 'revisore@presto.test'],
            ['name' => 'Revisore', 'password' => 'password'],
        );
        $revisor->is_revisor = true;
        $revisor->save();

        // annunci lasciati da revisionare, per provare la zona revisore
        $pending = ['Bicicletta da corsa in carbonio', 'Fiat Panda 1.2 2015', 'Nintendo Switch OLED', 'Scarpe da trekking n. 42'];

        // i personaggi delle User Story: nessuno è revisore, così nella demo Pablo può candidarsi
        $users = collect(['Linda', 'Pino', 'Pablo', 'Guohua'])->mapWithKeys(function ($name) {
            $user = User::firstOrCreate(
                ['email' => strtolower($name).'@presto.test'],
                ['name' => $name, 'password' => 'password'],
            );
            $user->is_revisor = false;
            $user->save();

            return [$name => $user];
        });

        // [titolo, prezzo, categoria, venditore, giorni fa, descrizione]
        $articles = [
            ['iPhone 13 128GB', 390, 'Elettronica', 'Linda', 0, "Usato con cura, sempre con cover e vetro temperato.\nBatteria all'88%, con scatola e cavo."],
            ['Bicicletta da corsa in carbonio', 850, 'Sport', 'Guohua', 0, 'Telaio taglia M, gruppo Shimano 105. Pochi chilometri, la vendo perché passo alla mountain bike.'],
            ['Casco da stormtrooper', 149.90, 'Giocattoli e collezionismo', 'Linda', 1, 'Replica ufficiale in ottime condizioni, usata solo per un cosplay.'],
            ['Divano 3 posti grigio', 220, 'Casa e giardino', 'Pablo', 1, 'Divano in tessuto sfoderabile, 210 cm. Da ritirare a mano, terzo piano senza ascensore.'],
            ['Fiat Panda 1.2 2015', 5200, 'Motori', 'Guohua', 2, "92.000 km, tagliandi certificati.\nGomme quattro stagioni nuove."],
            ['Giacca di pelle nera taglia M', 60, 'Abbigliamento', 'Linda', 2, 'Indossata pochissimo, non mi sta più. Nessun graffio.'],
            ['Collezione Harry Potter (7 libri)', 45, 'Libri e riviste', 'Pablo', 3, 'Edizione Salani, copertina rigida. Qualche segno del tempo sulle copertine.'],
            ['Chitarra acustica Yamaha F310', 90, 'Musica e film', 'Pino', 3, 'Perfetta per iniziare, con custodia morbida e accordatore.'],
            ['Trilocale in centro a Bari', 189000, 'Immobili', 'Pablo', 4, 'Trilocale di 85 mq al secondo piano, ristrutturato nel 2022. Classe energetica B.'],
            ['Cuccia per cani taglia grande', 35, 'Animali', 'Pino', 4, 'Cuccia imbottita lavabile, 100x70 cm. Il mio cane ha deciso che preferisce il divano.'],
            ['Nintendo Switch OLED', 230, 'Elettronica', 'Pino', 5, 'Con due joy-con e Mario Kart 8. Schermo perfetto.'],
            ['Spada laser giocattolo', 25, 'Giocattoli e collezionismo', 'Linda', 6, 'Spada laser rossa con luci e suoni, funziona perfettamente.'],
            ['Tapis roulant pieghevole', 180, 'Sport', 'Guohua', 7, 'Velocità fino a 12 km/h, si piega e sta sotto il letto.'],
            ['Vinili anni 80 (lotto da 20)', 120, 'Musica e film', 'Pablo', 8, 'Lotto di 20 vinili tra pop e rock anni 80, tutti testati.'],
            ['Scooter Honda SH 125', 2300, 'Motori', 'Pino', 9, 'Anno 2018, 21.000 km. Bauletto incluso.'],
            ['Monitor 27" 4K', 210, 'Elettronica', 'Pablo', 10, 'Monitor IPS 27 pollici, 4K, con cavo HDMI e DisplayPort.'],
            ['Set di pentole antiaderenti', 40, 'Casa e giardino', 'Linda', 11, 'Set da 8 pezzi, usato pochissimo, va bene anche su induzione.'],
            ['Scarpe da trekking n. 42', 55, 'Abbigliamento', 'Guohua', 12, 'Impermeabili, usate per due escursioni.'],
        ];

        foreach ($articles as $i => [$title, $price, $category, $seller, $daysAgo, $description]) {
            $article = $users[$seller]->articles()->firstOrCreate(
                ['title' => $title],
                [
                    'price' => $price,
                    'description' => $description,
                    'category_id' => Category::where('name', $category)->value('id'),
                ],
            );

            // date diverse, così l'ordine "dal più recente" si vede
            $article->created_at = now()->subDays($daysAgo)->subHours($i + 1);

            // tutti accettati dal revisore un'ora dopo l'inserimento, tranne quelli in $pending
            if (in_array($title, $pending)) {
                $article->is_accepted = null;
                $article->revisor_id = null;
                $article->revised_at = null;
            } else {
                $article->is_accepted = true;
                $article->revisor_id = $revisor->id;
                $article->revised_at = $article->created_at->copy()->addHour();
            }

            $article->save();
        }
    }
}
