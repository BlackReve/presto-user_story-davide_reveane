<?php

// Traducciones de la interfaz: español. Mismas claves que lang/it/ui.php.

return [

    // --- General ---
    'close' => 'Cerrar',
    'language' => 'Idioma',
    'back_home' => 'Volver al inicio',
    'or' => 'o',

    // --- Navbar ---
    'home' => 'Inicio',
    'all_articles' => 'Todos los anuncios',
    'categories_menu' => 'Categorías',
    'insert_article' => 'Publicar anuncio',
    'search_short' => 'Buscar anuncios...',
    'revisor_zone' => 'Zona revisor',
    'to_be_revised' => 'anuncios por revisar',
    'hello' => 'Hola, :name',
    'my_articles' => 'Mis anuncios',
    'work_with_us' => 'Trabaja con nosotros',
    'logout' => 'Cerrar sesión',
    'login' => 'Iniciar sesión',
    'register' => 'Registrarse',
    'open_menu' => 'Abrir el menú',

    // --- Footer ---
    'footer_tagline' => 'Presto.it: compra y vende en un instante, en toda la galaxia.',
    'useful_links' => 'Enlaces útiles',
    'follow_us' => 'Síguenos',
    'rights' => 'Todos los derechos reservados',

    // --- Homepage ---
    'hero_subtitle' => '¿Tienes cosas que ya no usas? Deshazte de ellas: ponlas en venta en un instante.',
    'step1_title' => '1. Regístrate',
    'step1_text' => 'Solo nombre, email y contraseña. Si ya tienes una cuenta, inicia sesión.',
    'step2_title' => '2. Publica',
    'step2_text' => 'Título, precio, categoría y una descripción: tu anuncio está en línea.',
    'step3_title' => '3. Deshazte de ello',
    'step3_text' => 'Encuentras todos tus anuncios en "Mis anuncios": cuando vendes, lo eliminas.',
    'latest_articles' => 'Últimos anuncios',
    'see_all_articles' => 'Ver todos los anuncios',
    'no_articles_first' => 'Aún no hay anuncios: ¡publica el primero!',
    'browse_by_category' => 'Buscar por categoría',

    // --- Tarjeta y cuadrícula ---
    'photo_of' => 'Foto de :title',
    'photo_n_of' => 'Foto :n de :title',
    'see_article' => 'Ver anuncio',
    'no_articles' => 'Aún no hay anuncios.',
    'insert_an_article' => 'Publica un anuncio',

    // --- Búsqueda ---
    'search_placeholder' => 'Busca por título, descripción o categoría...',
    'search_aria' => 'Buscar en los anuncios',
    'search_title' => 'Búsqueda: :query',
    'results_for' => 'Resultados para ":query"',
    'results_count' => '{0} Ningún anuncio encontrado|{1} :count anuncio encontrado|[2,*] :count anuncios encontrados',
    'no_results' => 'Ningún anuncio encontrado. Prueba con otra palabra o explora una categoría:',

    // --- Listas ---
    'articles_sorted' => '{0} Ningún anuncio|{1} :count anuncio, del más reciente|[2,*] :count anuncios, del más reciente',
    'category_word' => 'categoría',
    'no_articles_in_category' => 'Ningún anuncio en esta categoría, por ahora.',

    // --- Inicio de sesión y registro ---
    'email' => 'Email',
    'password' => 'Contraseña',
    'remember_me' => 'Recuérdame',
    'no_account' => '¿No tienes una cuenta?',
    'name' => 'Nombre',
    'confirm_password' => 'Confirmar contraseña',
    'have_account' => '¿Ya tienes una cuenta?',
    'auth_reason' => 'Para publicar y gestionar tus anuncios necesitas una cuenta: inicia sesión o regístrate para continuar.',

    // --- Detalle del anuncio ---
    'description' => 'Descripción',
    'sold_by' => 'Vendido por',
    'published' => 'Publicado :ago (:date)',
    'previous' => 'Anterior',
    'next' => 'Siguiente',
    'pending_alert' => 'Este anuncio está pendiente de revisión: el público aún no lo ve.',
    'rejected_alert' => 'Este anuncio ha sido rechazado: el público no lo ve.',
    'own_article' => 'Este es uno de tus anuncios:',
    'manage_from_mine' => 'gestiónalo desde tus anuncios',
    'other_in_category' => 'Más anuncios en :category',

    // --- Publicar anuncio ---
    'create_title' => 'Publica tu anuncio',
    'title_label' => 'Título',
    'title_placeholder' => 'Ej. Casco de soldado imperial',
    'price_label' => 'Precio',
    'price_placeholder' => 'Ej. 49.90',
    'category_label' => 'Categoría',
    'choose_category' => 'Elige una categoría',
    'description_placeholder' => 'Describe el objeto: estado, detalles, por qué lo vendes...',
    'chars_counter' => 'caracteres (mínimo 10)',
    'publish' => 'Publicar anuncio',
    'saving' => 'Guardando...',
    'article_created' => '¡Anuncio ":title" publicado correctamente!',
    'created_text' => 'Un revisor lo comprobará pronto: en cuanto sea aceptado, todos podrán verlo. Mientras tanto lo encuentras en "Mis anuncios", donde ves cómo va la revisión.',
    'go_to_mine' => 'Ir a mis anuncios',
    'fill_again' => 'rellena de nuevo el formulario para vender otro objeto.',

    // mensajes de validación del formulario (Livewire)
    'val_title_required' => 'El título es obligatorio',
    'val_title_min' => 'El título debe tener al menos :min caracteres',
    'val_title_max' => 'El título puede tener como máximo :max caracteres',
    'val_description_required' => 'La descripción es obligatoria',
    'val_description_min' => 'La descripción debe tener al menos :min caracteres',
    'val_description_max' => 'La descripción puede tener como máximo :max caracteres',
    'val_price_required' => 'El precio es obligatorio',
    'val_price_numeric' => 'El precio debe ser un número',
    'val_price_min' => 'El precio no puede ser negativo',
    'val_price_max' => 'El precio es demasiado alto',
    'val_category_required' => 'Elige una categoría',
    'val_category_exists' => 'La categoría elegida no existe',

    // --- Mis anuncios ---
    'new_article' => 'Nuevo anuncio',
    'inserted_on' => 'Publicado el :date',
    'status_pending' => 'En revisión',
    'status_accepted' => 'Publicado',
    'status_rejected' => 'Rechazado: no es visible',
    'delete_confirm' => '¿De verdad quieres eliminar el anuncio ":title"?',
    'sold_delete' => 'Vendido / eliminar',
    'no_articles_mine' => 'Aún no tienes ningún anuncio.',
    'insert_first' => 'Publica el primero',
    'article_deleted' => 'Anuncio ":title" eliminado.',

    // --- Zona revisor ---
    'stat_queue' => 'por revisar',
    'stat_today' => 'revisados hoy',
    'stat_total' => 'revisados en total',
    'last_operation_accepted' => 'Última acción: has aceptado ":title"',
    'last_operation_rejected' => 'Última acción: has rechazado ":title"',
    'undo' => 'Deshacer',
    'inserted_by' => 'Publicado por :name el :date (:ago)',
    'accept' => 'Aceptar',
    'reject' => 'Rechazar',
    'nothing_to_review' => 'Ningún anuncio por revisar',
    'queue_done' => 'Has terminado la cola: vuelve más tarde para nuevos anuncios.',

    // mensajes tras las acciones del revisor
    'already_revised' => 'El anuncio ":title" ya ha sido revisado.',
    'cannot_review_own' => 'No puedes revisar un anuncio tuyo.',
    'article_accepted' => 'Has aceptado el anuncio ":title".',
    'article_rejected' => 'Has rechazado el anuncio ":title".',
    'nothing_to_undo' => 'No hay acciones que deshacer.',
    'undo_done' => 'Acción deshecha: ":title" vuelve a estar por revisar.',
    'revisor_only' => 'Zona reservada a los revisores: puedes presentar tu candidatura en "Trabaja con nosotros".',

    // --- Trabaja con nosotros ---
    'wwu_subtitle' => 'Hazte revisor de Presto.it: un ingreso extra, cuando quieras y desde donde quieras.',
    'wwu_check_title' => 'Revisas',
    'wwu_check_text' => 'Miras los nuevos anuncios uno a uno, empezando por el más antiguo.',
    'wwu_decide_title' => 'Decides',
    'wwu_decide_text' => 'Aceptas los correctos y rechazas los que no cumplen las normas.',
    'wwu_free_title' => 'Con libertad',
    'wwu_free_text' => 'Sin horarios: trabajas cuando tienes tiempo y ves cuántos anuncios has revisado.',
    'wwu_already' => '¡Ya formas parte del equipo!',
    'wwu_go_zone' => 'Ir a la zona revisor',
    'wwu_apply' => 'Preséntate',
    'wwu_privacy' => 'Enviaremos al equipo tu nombre (:name) y tu email (:email) junto con tu mensaje.',
    'wwu_motivation_label' => '¿Por qué quieres ser revisor?',
    'wwu_motivation_placeholder' => 'Cuéntanos algo de ti: experiencia, cuánto tiempo tienes disponible...',
    'wwu_send' => 'Enviar candidatura',
    'wwu_need_account' => 'Para presentarte necesitas una cuenta.',
    'motivation_required' => 'Cuéntanos por qué quieres entrar en el equipo',
    'motivation_min' => 'Escribe al menos :min caracteres',
    'motivation_max' => 'Puedes escribir como máximo :max caracteres',
    'already_revisor' => '¡Ya eres revisor!',
    'request_sent' => '¡Solicitud enviada! Te escribiremos en cuanto el equipo la haya valorado.',
    'made_revisor' => ':name ahora es revisor.',

    // --- Páginas de error ---
    'e404_page' => 'Página no encontrada',
    'e404_title' => 'Esta página no está en la galaxia',
    'e404_text' => 'Puede que el anuncio que buscas ya se haya vendido y el vendedor lo haya eliminado.',
    'e404_button' => 'Ver otros anuncios',
    'e403_page' => 'Acceso denegado',
    'e403_text' => 'El enlace que has usado no es válido o ha caducado.',

    // --- Correo ---
    'mail_request_subject' => 'Solicitud de revisor: :name',
    'mail_request_title' => 'Nueva solicitud para ser revisor',
    'mail_request_intro' => 'Estos son los datos del usuario que quiere entrar en el equipo:',
    'mail_since' => 'Registrado desde',
    'mail_articles' => 'Anuncios publicados',
    'mail_why' => 'Por qué quiere colaborar:',
    'mail_accept_intro' => 'Si quieres aceptarlo, haz clic aquí (el enlace vale 7 días):',
    'mail_make_revisor' => 'Hacer revisor a :name',
    'mail_welcome_subject' => 'Bienvenido al equipo de revisores de Presto.it',
    'mail_welcome_title' => '¡Bienvenido al equipo, :name!',
    'mail_welcome_text1' => 'Tu solicitud ha sido aceptada: desde ahora eres revisor de Presto.it.',
    'mail_welcome_text2' => 'Inicia sesión y abre la Zona revisor desde el menú: encontrarás los anuncios por revisar, uno a uno. Puedes trabajar cuando quieras.',

    // --- Fotos (User Story #5) ---
    'photos_label' => 'Fotos',
    'photos_help' => 'Puedes elegir varias a la vez, incluso en varias veces: máximo 6 fotos, cada una hasta 1 MB. La primera es la portada.',
    'photos_uploading' => 'Subiendo las fotos...',
    'cover' => 'Portada',
    'make_cover' => 'Usar como portada',
    'remove' => 'Quitar',
    'remove_photo' => 'Quitar la foto :n',
    'no_photos' => 'El vendedor no ha subido fotos.',

    // Google Vision (User Story #7)
    'labels' => 'Etiquetas',
    'no_labels' => 'Sin etiquetas',
    'ratings' => 'Contenido',
    'rating_adult' => 'Para adultos',
    'rating_violence' => 'Violencia',
    'rating_spoof' => 'Parodia / fotomontaje',
    'rating_racy' => 'Provocativo',
    'rating_medical' => 'Médico',
    'photos_count' => '{0} ninguna foto|{1} :count foto|[2,*] :count fotos',
    'val_image_type' => 'Solo puedes subir imágenes (jpg, png, webp...)',
    'val_image_size' => 'Cada foto puede pesar como máximo 1 MB',
    'val_images_max' => 'Puedes subir como máximo :max fotos por anuncio',

    // --- Categorías: la clave es el nombre guardado en la base de datos ---
    'categories' => [
        'Elettronica' => 'Electrónica',
        'Motori' => 'Motor',
        'Sport' => 'Deportes',
        'Immobili' => 'Inmuebles',
        'Abbigliamento' => 'Ropa',
        'Casa e giardino' => 'Casa y jardín',
        'Libri e riviste' => 'Libros y revistas',
        'Musica e film' => 'Música y películas',
        'Giocattoli e collezionismo' => 'Juguetes y coleccionismo',
        'Animali' => 'Animales',
    ],

];
