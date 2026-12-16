# Presto.it

Portale di annunci (progetto finale Aulab Hackademy 142), fatto con Laravel, Livewire e Bootstrap.

## Come avviare il progetto

1. Scaricare i pacchetti:
   ```
   composer install
   npm install
   ```
2. Copiare `.env.example` in `.env`, inserire i dati del database e poi:
   ```
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   php artisan scout:import "App\Models\Article"
   ```
3. In `php.ini` attivare `extension=gd` ed `extension=exif` (servono per ritaglio, watermark e censura dei volti).
4. **Google Vision (User Story 7 e 8):**
   - copiare il file delle chiavi del corso nella root del progetto con il nome esatto **`google_credential.json`**. Non è su GitHub perché è nel `.gitignore`: senza questo file le etichette (labels), i controlli dei contenuti e la censura dei volti non funzionano;
   - **su Windows** serve il certificato SSL, altrimenti Google risponde con "cURL error 60": scaricare `cacert.pem` da https://curl.se/docs/caextract.html, metterlo nella cartella di PHP e in `php.ini` scrivere
     ```
     curl.cainfo = "C:\percorso\di\php\cacert.pem"
     ```
5. Avviare **tre terminali**:
   ```
   php artisan serve
   npm run dev
   php artisan queue:work
   ```
   `queue:work` esegue i job delle foto. Va riavviato (Ctrl+C e di nuovo `php artisan queue:work`) dopo ogni modifica ai job.

## Come provare le foto

1. Registrarsi e pubblicare un annuncio con una foto (meglio con delle persone).
2. Nel terminale di `queue:work` partono, uno dopo l'altro: `RemoveFaces` (censura dei volti), `ResizeImage` (ritaglio 900x600 e watermark), `GoogleVisionSafeSearch` (controllo dei contenuti) e `GoogleVisionLabelImage` (etichette). Devono finire tutti con `DONE`.
3. Rendere revisore un utente (anche lo stesso che ha pubblicato):
   ```
   php artisan app:make-user-revisor email@esempio.it
   ```
4. Nella **Zona revisore** ogni foto ha una card con le etichette (es. `#People, #Denim,`) e le icone dei controlli (verde = ok, giallo = possibile, rosso = molto probabile). La zona revisore mostra prima l'annuncio più vecchio da revisionare.
