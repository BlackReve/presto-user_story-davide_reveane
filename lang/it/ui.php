<?php

// Traduzioni dell'interfaccia: italiano.
// Uso nelle viste: {{ __('ui.chiave') }}. Le chiavi sono le stesse in lang/en/ui.php e lang/es/ui.php.

return [

    // --- Generali ---
    'close' => 'Chiudi',
    'language' => 'Lingua',
    'back_home' => 'Torna alla home',
    'or' => 'oppure',

    // --- Navbar ---
    'home' => 'Home',
    'all_articles' => 'Tutti gli annunci',
    'categories_menu' => 'Categorie',
    'insert_article' => 'Inserisci annuncio',
    'search_short' => 'Cerca annunci...',
    'revisor_zone' => 'Zona revisore',
    'to_be_revised' => 'annunci da revisionare',
    'hello' => 'Ciao, :name',
    'my_articles' => 'I miei annunci',
    'work_with_us' => 'Lavora con noi',
    'logout' => 'Logout',
    'login' => 'Accedi',
    'register' => 'Registrati',
    'open_menu' => 'Apri il menu',

    // --- Footer ---
    'footer_tagline' => 'Presto.it: compra e vendi in un lampo, in tutta la galassia.',
    'useful_links' => 'Link utili',
    'follow_us' => 'Seguici',
    'rights' => 'Tutti i diritti riservati',

    // --- Homepage ---
    'hero_subtitle' => 'Hai oggetti che non usi più? Liberatene: mettili in vendita in un lampo.',
    'step1_title' => '1. Registrati',
    'step1_text' => 'Bastano nome, email e password. Se hai già un account, accedi.',
    'step2_title' => '2. Pubblica',
    'step2_text' => 'Titolo, prezzo, categoria e una descrizione: il tuo annuncio è online.',
    'step3_title' => '3. Liberatene',
    'step3_text' => 'Trovi tutti i tuoi annunci in "I miei annunci": quando vendi, lo elimini.',
    'latest_articles' => 'Ultimi annunci',
    'see_all_articles' => 'Vedi tutti gli annunci',
    'no_articles_first' => 'Ancora nessun annuncio: pubblica il primo!',
    'browse_by_category' => 'Cerca per categoria',

    // --- Card e griglia ---
    'photo_of' => 'Foto di :title',
    'photo_n_of' => 'Foto :n di :title',
    'see_article' => 'Vedi annuncio',
    'no_articles' => 'Non ci sono ancora annunci.',
    'insert_an_article' => 'Inserisci un annuncio',

    // --- Ricerca ---
    'search_placeholder' => 'Cerca per titolo, descrizione o categoria...',
    'search_aria' => 'Cerca tra gli annunci',
    'search_title' => 'Ricerca: :query',
    'results_for' => 'Risultati per ":query"',
    'results_count' => '{0} Nessun annuncio trovato|{1} :count annuncio trovato|[2,*] :count annunci trovati',
    'no_results' => 'Nessun annuncio trovato. Prova con un\'altra parola o sfoglia una categoria:',

    // --- Elenchi ---
    'articles_sorted' => '{0} Nessun annuncio|{1} :count annuncio, dal più recente|[2,*] :count annunci, dal più recente',
    'category_word' => 'categoria',
    'no_articles_in_category' => 'Nessun annuncio in questa categoria, per ora.',

    // --- Login e registrazione ---
    'email' => 'Email',
    'password' => 'Password',
    'remember_me' => 'Ricordami',
    'no_account' => 'Non hai un account?',
    'name' => 'Nome',
    'confirm_password' => 'Conferma password',
    'have_account' => 'Hai già un account?',
    'auth_reason' => 'Per inserire e gestire i tuoi annunci serve un account: accedi o registrati per continuare.',

    // --- Dettaglio annuncio ---
    'description' => 'Descrizione',
    'sold_by' => 'Venduto da',
    'published' => 'Pubblicato :ago (:date)',
    'previous' => 'Precedente',
    'next' => 'Successiva',
    'pending_alert' => 'Questo annuncio è in attesa di revisione: il pubblico non lo vede ancora.',
    'rejected_alert' => 'Questo annuncio è stato rifiutato: il pubblico non lo vede.',
    'own_article' => 'Questo è un tuo annuncio:',
    'manage_from_mine' => 'gestiscilo dai tuoi annunci',
    'other_in_category' => 'Altri annunci in :category',

    // --- Inserimento annuncio ---
    'create_title' => 'Inserisci il tuo annuncio',
    'title_label' => 'Titolo',
    'title_placeholder' => 'Es. Casco da stormtrooper',
    'price_label' => 'Prezzo',
    'price_placeholder' => 'Es. 49.90',
    'category_label' => 'Categoria',
    'choose_category' => 'Scegli una categoria',
    'description_placeholder' => 'Descrivi l\'oggetto: condizioni, dettagli, perché lo vendi...',
    'chars_counter' => 'caratteri (minimo 10)',
    'publish' => 'Pubblica annuncio',
    'saving' => 'Salvataggio...',
    'article_created' => 'Annuncio ":title" inserito correttamente!',
    'created_text' => 'Un revisore lo controllerà a breve: appena viene accettato sarà visibile a tutti. Intanto lo trovi in "I miei annunci", dove vedi a che punto è la revisione.',
    'go_to_mine' => 'Vai ai miei annunci',
    'fill_again' => 'compila di nuovo il modulo per vendere un altro oggetto.',

    // messaggi di validazione del form (Livewire)
    'val_title_required' => 'Il titolo è obbligatorio',
    'val_title_min' => 'Il titolo deve avere almeno :min caratteri',
    'val_title_max' => 'Il titolo può avere al massimo :max caratteri',
    'val_description_required' => 'La descrizione è obbligatoria',
    'val_description_min' => 'La descrizione deve avere almeno :min caratteri',
    'val_description_max' => 'La descrizione può avere al massimo :max caratteri',
    'val_price_required' => 'Il prezzo è obbligatorio',
    'val_price_numeric' => 'Il prezzo deve essere un numero',
    'val_price_min' => 'Il prezzo non può essere negativo',
    'val_price_max' => 'Il prezzo è troppo alto',
    'val_category_required' => 'Scegli una categoria',
    'val_category_exists' => 'La categoria scelta non esiste',

    // --- I miei annunci ---
    'new_article' => 'Nuovo annuncio',
    'inserted_on' => 'Inserito il :date',
    'status_pending' => 'In revisione',
    'status_accepted' => 'Pubblicato',
    'status_rejected' => 'Rifiutato: non è visibile',
    'delete_confirm' => 'Vuoi davvero eliminare l\'annuncio ":title"?',
    'sold_delete' => 'Venduto / elimina',
    'no_articles_mine' => 'Non hai ancora nessun annuncio.',
    'insert_first' => 'Inserisci il primo',
    'article_deleted' => 'Annuncio ":title" eliminato.',

    // --- Zona revisore ---
    'stat_queue' => 'da revisionare',
    'stat_today' => 'revisionati oggi',
    'stat_total' => 'revisionati in totale',
    'last_operation_accepted' => 'Ultima operazione: hai accettato ":title"',
    'last_operation_rejected' => 'Ultima operazione: hai rifiutato ":title"',
    'undo' => 'Annulla',
    'inserted_by' => 'Inserito da :name il :date (:ago)',
    'accept' => 'Accetta',
    'reject' => 'Rifiuta',
    'nothing_to_review' => 'Nessun annuncio da revisionare',
    'queue_done' => 'Hai finito la coda: torna più tardi per nuovi annunci.',

    // messaggi dopo le azioni del revisore
    'already_revised' => 'L\'annuncio ":title" è già stato revisionato.',
    'cannot_review_own' => 'Non puoi revisionare un tuo annuncio.',
    'article_accepted' => 'Hai accettato l\'annuncio ":title".',
    'article_rejected' => 'Hai rifiutato l\'annuncio ":title".',
    'nothing_to_undo' => 'Non ci sono operazioni da annullare.',
    'undo_done' => 'Operazione annullata: ":title" è di nuovo da revisionare.',
    'revisor_only' => 'Zona riservata ai revisori: puoi candidarti da "Lavora con noi".',

    // --- Lavora con noi ---
    'wwu_subtitle' => 'Diventa revisore di Presto.it: un\'entrata extra, quando vuoi e da dove vuoi.',
    'wwu_check_title' => 'Controlli',
    'wwu_check_text' => 'Guardi i nuovi annunci uno alla volta, dal più vecchio.',
    'wwu_decide_title' => 'Decidi',
    'wwu_decide_text' => 'Accetti quelli corretti e rifiuti quelli che non rispettano le regole.',
    'wwu_free_title' => 'In libertà',
    'wwu_free_text' => 'Nessun orario: lavori quando hai tempo e vedi quanti annunci hai revisionato.',
    'wwu_already' => 'Fai già parte del team!',
    'wwu_go_zone' => 'Vai alla zona revisore',
    'wwu_apply' => 'Candidati',
    'wwu_privacy' => 'Invieremo al team il tuo nome (:name) e la tua email (:email) insieme al tuo messaggio.',
    'wwu_motivation_label' => 'Perché vuoi diventare revisore?',
    'wwu_motivation_placeholder' => 'Raccontaci qualcosa di te: esperienza, quanto tempo hai a disposizione...',
    'wwu_send' => 'Invia candidatura',
    'wwu_need_account' => 'Per candidarti devi avere un account.',
    'motivation_required' => 'Raccontaci perché vuoi entrare nel team',
    'motivation_min' => 'Scrivi almeno :min caratteri',
    'motivation_max' => 'Puoi scrivere al massimo :max caratteri',
    'already_revisor' => 'Sei già un revisore!',
    'request_sent' => 'Richiesta inviata! Ti scriveremo appena il team l\'avrà valutata.',
    'made_revisor' => ':name ora è un revisore.',

    // --- Pagine di errore ---
    'e404_page' => 'Pagina non trovata',
    'e404_title' => 'Questa pagina non è nella galassia',
    'e404_text' => 'L\'annuncio che cerchi potrebbe essere già stato venduto e rimosso dal venditore.',
    'e404_button' => 'Guarda gli altri annunci',
    'e403_page' => 'Accesso negato',
    'e403_text' => 'Il link che hai usato non è valido oppure è scaduto.',

    // --- Mail ---
    'mail_request_subject' => 'Richiesta revisore: :name',
    'mail_request_title' => 'Nuova richiesta per diventare revisore',
    'mail_request_intro' => 'Questi sono i dati dell\'utente che vuole entrare nel team:',
    'mail_since' => 'Iscritto dal',
    'mail_articles' => 'Annunci pubblicati',
    'mail_why' => 'Perché vuole collaborare:',
    'mail_accept_intro' => 'Se vuoi accettarlo, clicca qui (il link vale 7 giorni):',
    'mail_make_revisor' => 'Rendi :name revisore',
    'mail_welcome_subject' => 'Benvenuto nel team dei revisori di Presto.it',
    'mail_welcome_title' => 'Benvenuto nel team, :name!',
    'mail_welcome_text1' => 'La tua richiesta è stata accettata: da ora sei un revisore di Presto.it.',
    'mail_welcome_text2' => 'Accedi al sito e apri la Zona revisore dal menu: troverai gli annunci da controllare, uno alla volta. Puoi lavorare quando vuoi.',

    // --- Foto (User Story #5) ---
    'photos_label' => 'Foto',
    'photos_help' => 'Puoi sceglierne più di una insieme, anche in più volte: massimo 6 foto, ognuna fino a 1 MB. La prima è la copertina.',
    'photos_uploading' => 'Caricamento delle foto...',
    'cover' => 'Copertina',
    'make_cover' => 'Usa come copertina',
    'remove' => 'Rimuovi',
    'remove_photo' => 'Rimuovi la foto :n',
    'no_photos' => 'Il venditore non ha caricato foto.',

    // Google Vision (User Story #7)
    'labels' => 'Etichette',
    'no_labels' => 'Nessuna etichetta',
    'ratings' => 'Contenuti',
    'rating_adult' => 'Per adulti',
    'rating_violence' => 'Violenza',
    'rating_spoof' => 'Satira / fotomontaggio',
    'rating_racy' => 'Ammiccante',
    'rating_medical' => 'Medico',
    'photos_count' => '{0} nessuna foto|{1} :count foto|[2,*] :count foto',
    'val_image_type' => 'Puoi caricare solo immagini (jpg, png, webp...)',
    'val_image_size' => 'Ogni foto può pesare al massimo 1 MB',
    'val_images_max' => 'Puoi caricare al massimo :max foto per annuncio',

    // --- Categorie: la chiave è il nome salvato nel database ---
    'categories' => [
        'Elettronica' => 'Elettronica',
        'Motori' => 'Motori',
        'Sport' => 'Sport',
        'Immobili' => 'Immobili',
        'Abbigliamento' => 'Abbigliamento',
        'Casa e giardino' => 'Casa e giardino',
        'Libri e riviste' => 'Libri e riviste',
        'Musica e film' => 'Musica e film',
        'Giocattoli e collezionismo' => 'Giocattoli e collezionismo',
        'Animali' => 'Animali',
    ],

];
