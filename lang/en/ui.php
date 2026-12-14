<?php

// Interface translations: English. Same keys as lang/it/ui.php.

return [

    // --- General ---
    'close' => 'Close',
    'language' => 'Language',
    'back_home' => 'Back to home',
    'or' => 'or',

    // --- Navbar ---
    'home' => 'Home',
    'all_articles' => 'All ads',
    'categories_menu' => 'Categories',
    'insert_article' => 'Post an ad',
    'search_short' => 'Search ads...',
    'revisor_zone' => 'Reviewer area',
    'to_be_revised' => 'ads to review',
    'hello' => 'Hi, :name',
    'my_articles' => 'My ads',
    'work_with_us' => 'Work with us',
    'logout' => 'Logout',
    'login' => 'Log in',
    'register' => 'Sign up',
    'open_menu' => 'Open the menu',

    // --- Footer ---
    'footer_tagline' => 'Presto.it: buy and sell in a flash, all across the galaxy.',
    'useful_links' => 'Useful links',
    'follow_us' => 'Follow us',
    'rights' => 'All rights reserved',

    // --- Homepage ---
    'hero_subtitle' => 'Got things you no longer use? Get rid of them: put them up for sale in a flash.',
    'step1_title' => '1. Sign up',
    'step1_text' => 'Just a name, an email and a password. Already have an account? Log in.',
    'step2_title' => '2. Post',
    'step2_text' => 'Title, price, category and a description: your ad is online.',
    'step3_title' => '3. Let it go',
    'step3_text' => 'All your ads are in "My ads": once it is sold, delete it.',
    'latest_articles' => 'Latest ads',
    'see_all_articles' => 'See all ads',
    'no_articles_first' => 'No ads yet: post the first one!',
    'browse_by_category' => 'Browse by category',

    // --- Card and grid ---
    'photo_of' => 'Photo of :title',
    'photo_n_of' => 'Photo :n of :title',
    'see_article' => 'View ad',
    'no_articles' => 'There are no ads yet.',
    'insert_an_article' => 'Post an ad',

    // --- Search ---
    'search_placeholder' => 'Search by title, description or category...',
    'search_aria' => 'Search the ads',
    'search_title' => 'Search: :query',
    'results_for' => 'Results for ":query"',
    'results_count' => '{0} No ads found|{1} :count ad found|[2,*] :count ads found',
    'no_results' => 'No ads found. Try another word or browse a category:',

    // --- Lists ---
    'articles_sorted' => '{0} No ads|{1} :count ad, newest first|[2,*] :count ads, newest first',
    'category_word' => 'category',
    'no_articles_in_category' => 'No ads in this category, for now.',

    // --- Login and sign up ---
    'email' => 'Email',
    'password' => 'Password',
    'remember_me' => 'Remember me',
    'no_account' => 'Don\'t have an account?',
    'name' => 'Name',
    'confirm_password' => 'Confirm password',
    'have_account' => 'Already have an account?',
    'auth_reason' => 'You need an account to post and manage your ads: log in or sign up to continue.',

    // --- Ad detail ---
    'description' => 'Description',
    'sold_by' => 'Sold by',
    'published' => 'Posted :ago (:date)',
    'previous' => 'Previous',
    'next' => 'Next',
    'pending_alert' => 'This ad is waiting for review: the public cannot see it yet.',
    'rejected_alert' => 'This ad was rejected: the public cannot see it.',
    'own_article' => 'This is one of your ads:',
    'manage_from_mine' => 'manage it from your ads',
    'other_in_category' => 'More ads in :category',

    // --- Post an ad ---
    'create_title' => 'Post your ad',
    'title_label' => 'Title',
    'title_placeholder' => 'E.g. Stormtrooper helmet',
    'price_label' => 'Price',
    'price_placeholder' => 'E.g. 49.90',
    'category_label' => 'Category',
    'choose_category' => 'Choose a category',
    'description_placeholder' => 'Describe the item: condition, details, why you are selling it...',
    'chars_counter' => 'characters (minimum 10)',
    'publish' => 'Post ad',
    'saving' => 'Saving...',
    'article_created' => 'Ad ":title" posted successfully!',
    'created_text' => 'A reviewer will check it soon: once accepted, everyone will see it. Meanwhile you can find it in "My ads", where you can follow the review.',
    'go_to_mine' => 'Go to my ads',
    'fill_again' => 'fill in the form again to sell another item.',

    // form validation messages (Livewire)
    'val_title_required' => 'The title is required',
    'val_title_min' => 'The title must be at least :min characters',
    'val_title_max' => 'The title may not be longer than :max characters',
    'val_description_required' => 'The description is required',
    'val_description_min' => 'The description must be at least :min characters',
    'val_description_max' => 'The description may not be longer than :max characters',
    'val_price_required' => 'The price is required',
    'val_price_numeric' => 'The price must be a number',
    'val_price_min' => 'The price cannot be negative',
    'val_price_max' => 'The price is too high',
    'val_category_required' => 'Choose a category',
    'val_category_exists' => 'The selected category does not exist',

    // --- My ads ---
    'new_article' => 'New ad',
    'inserted_on' => 'Posted on :date',
    'status_pending' => 'Under review',
    'status_accepted' => 'Published',
    'status_rejected' => 'Rejected: not visible',
    'delete_confirm' => 'Do you really want to delete the ad ":title"?',
    'sold_delete' => 'Sold / delete',
    'no_articles_mine' => 'You have no ads yet.',
    'insert_first' => 'Post your first one',
    'article_deleted' => 'Ad ":title" deleted.',

    // --- Reviewer area ---
    'stat_queue' => 'to review',
    'stat_today' => 'reviewed today',
    'stat_total' => 'reviewed in total',
    'last_operation_accepted' => 'Last action: you accepted ":title"',
    'last_operation_rejected' => 'Last action: you rejected ":title"',
    'undo' => 'Undo',
    'inserted_by' => 'Posted by :name on :date (:ago)',
    'accept' => 'Accept',
    'reject' => 'Reject',
    'nothing_to_review' => 'No ads to review',
    'queue_done' => 'The queue is empty: come back later for new ads.',

    // reviewer action messages
    'already_revised' => 'The ad ":title" has already been reviewed.',
    'cannot_review_own' => 'You cannot review your own ad.',
    'article_accepted' => 'You accepted the ad ":title".',
    'article_rejected' => 'You rejected the ad ":title".',
    'nothing_to_undo' => 'There is nothing to undo.',
    'undo_done' => 'Action undone: ":title" is waiting for review again.',
    'revisor_only' => 'Reviewers only: you can apply from "Work with us".',

    // --- Work with us ---
    'wwu_subtitle' => 'Become a Presto.it reviewer: extra income, whenever and wherever you want.',
    'wwu_check_title' => 'Check',
    'wwu_check_text' => 'You look at new ads one at a time, oldest first.',
    'wwu_decide_title' => 'Decide',
    'wwu_decide_text' => 'Accept the good ones and reject those that break the rules.',
    'wwu_free_title' => 'Freedom',
    'wwu_free_text' => 'No fixed hours: work when you have time and see how many ads you reviewed.',
    'wwu_already' => 'You are already part of the team!',
    'wwu_go_zone' => 'Go to the reviewer area',
    'wwu_apply' => 'Apply',
    'wwu_privacy' => 'We will send the team your name (:name) and your email (:email) along with your message.',
    'wwu_motivation_label' => 'Why do you want to become a reviewer?',
    'wwu_motivation_placeholder' => 'Tell us about yourself: experience, how much time you have...',
    'wwu_send' => 'Send application',
    'wwu_need_account' => 'You need an account to apply.',
    'motivation_required' => 'Tell us why you want to join the team',
    'motivation_min' => 'Write at least :min characters',
    'motivation_max' => 'You can write at most :max characters',
    'already_revisor' => 'You are already a reviewer!',
    'request_sent' => 'Application sent! We will write to you as soon as the team has reviewed it.',
    'made_revisor' => ':name is now a reviewer.',

    // --- Error pages ---
    'e404_page' => 'Page not found',
    'e404_title' => 'This page is not in the galaxy',
    'e404_text' => 'The ad you are looking for may have been sold and removed by the seller.',
    'e404_button' => 'Browse other ads',
    'e403_page' => 'Access denied',
    'e403_text' => 'The link you used is not valid or has expired.',

    // --- Mail ---
    'mail_request_subject' => 'Reviewer application: :name',
    'mail_request_title' => 'New application to become a reviewer',
    'mail_request_intro' => 'These are the details of the user who wants to join the team:',
    'mail_since' => 'Member since',
    'mail_articles' => 'Ads posted',
    'mail_why' => 'Why they want to join:',
    'mail_accept_intro' => 'To accept them, click here (the link is valid for 7 days):',
    'mail_make_revisor' => 'Make :name a reviewer',
    'mail_welcome_subject' => 'Welcome to the Presto.it reviewer team',
    'mail_welcome_title' => 'Welcome to the team, :name!',
    'mail_welcome_text1' => 'Your application has been accepted: you are now a Presto.it reviewer.',
    'mail_welcome_text2' => 'Log in and open the Reviewer area from the menu: you will find the ads to check, one at a time. Work whenever you like.',

    // --- Photos (User Story #5) ---
    'photos_label' => 'Photos',
    'photos_help' => 'You can pick several at once, even in more than one go: up to 6 photos, 1 MB each. The first one is the cover.',
    'photos_uploading' => 'Uploading photos...',
    'cover' => 'Cover',
    'make_cover' => 'Use as cover',
    'remove' => 'Remove',
    'remove_photo' => 'Remove photo :n',
    'no_photos' => 'The seller did not upload any photos.',

    // Google Vision (User Story #7)
    'labels' => 'Labels',
    'no_labels' => 'No labels',
    'ratings' => 'Content',
    'rating_adult' => 'Adult',
    'rating_violence' => 'Violence',
    'rating_spoof' => 'Spoof',
    'rating_racy' => 'Racy',
    'rating_medical' => 'Medical',
    'photos_count' => '{0} no photos|{1} :count photo|[2,*] :count photos',
    'val_image_type' => 'You can only upload images (jpg, png, webp...)',
    'val_image_size' => 'Each photo can be at most 1 MB',
    'val_images_max' => 'You can upload at most :max photos per ad',

    // --- Categories: the key is the name stored in the database ---
    'categories' => [
        'Elettronica' => 'Electronics',
        'Motori' => 'Vehicles',
        'Sport' => 'Sports',
        'Immobili' => 'Real estate',
        'Abbigliamento' => 'Clothing',
        'Casa e giardino' => 'Home and garden',
        'Libri e riviste' => 'Books and magazines',
        'Musica e film' => 'Music and movies',
        'Giocattoli e collezionismo' => 'Toys and collectibles',
        'Animali' => 'Pets',
    ],

];
