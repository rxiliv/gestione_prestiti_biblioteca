<?php
    $prestiti = [
        [
            "genere" => "Romanzo",
            "titolo" => "Il nome della rosa",
            "utente" => "Marco Rossi",
            "giorni" => 21
        ],

        [
            "genere" => "Fantascienza",
            "titolo" => "Dune",
            "utente" => "Sara Bianchi",
            "giorni" => 38
        ],

        [
            "genere" => "Romanzo",
            "titolo" => "I promessi sposi",
            "utente" => "Luca Verdi",
            "giorni" => 55
        ],

        [
            "genere" => "Giallo",
            "titolo" => "Assassinio sull'Orient Express",
            "utente" => "Elena Neri",
            "giorni" => 14
        ],

        [
            "genere" => "Fantascienza",
            "titolo" => "Fondazione",
            "utente" => "Marco Rossi",
            "giorni" => 30
        ],

        [
            "genere" => "Giallo",
            "titolo" => "Il cane di terracotta",
            "utente" => "Giulia Gialli",
            "giorni" => 42
        ],

        [
            "genere" => "Romanzo",
            "titolo" => "Cent'anni di solitudine",
            "utente" => "Sara Bianchi",
            "giorni" => 33
        ],

        [
            "genere" => "Fantascienza",
            "titolo" => "Neuromante",
            "utente" => "Luca Verdi",
            "giorni" => 25
        ],
    ];

    $riepilogo = [];

    foreach ($prestiti as $libro) {
        $genere = $libro["genere"];
        $giorni = $libro["giorni"];

        if (!isset($genere, $riepilogo)) {
            $riepilogo[$genere] = [
                "giorni_totali"         => 0,
                "numero_prestiti"       => 0,
                "prestiti_in_ritardo"   => 0,
                "penale_totale"         => 0
            ];
        }

        $riepilogo[$genere]["giorni_totali"] += $giorni;
        $riepilogo[$genere]["numero_prestiti"]++;

        if ($giorni > 30) {
            $riepilogo[$genere]["prestiti_in_ritardo"]++;
            $penale = ($giorni - 30) * 0.5;
            $riepilogo[$genere]["penale_totale"] += $penale > 10 ? 10 : $penale;
        }
    }

    foreach ($riepilogo as $genere => $voce) {
        $riepilogo[$genere]["durata_media"] = round($voce["giorni_totali"] / $voce["numero_prestiti"], 2);
    }
?>