# Changelog sintetico

Solo cambiamenti significativi. Dettagli, prove e versioni precedenti sono nella cronologia Git; il diario pre-pulizia è nel commit `6ec7e27`, al percorso storico `docs/07-development/changelog.md`. Le guide correnti non richiedono di leggere quel diario.

## 9 dicembre 2026 — Due pagine formative e sottomenu Corsi

Diventare sommelier conserva i tre livelli, l’esame e le FAQ iniziali; la nuova pagina Dopo il diploma da sommelier raccoglie C&D e percorsi superiori, con fonti pertinenti e rimandi reciproci. URL e animazione della pagina iniziale conservati, compresa l’ancora storica dopo-il-diploma come rinvio. Menu Corsi: Corsi in programma, Corsi passati, Diventare sommelier, Dopo il diploma da sommelier. Prime due destinazioni sulle ancore dell’archivio esistente. Tema 1.6.181 pubblicato su Aruba per condividere lo stile formativo; testi e blocchi verificati, menu desktop/mobile e ricerca anonima collaudati.

## 9 dicembre 2026 — Soci in evidenza e Servizi nel menu

Tema 1.6.178 pubblicato su Aruba: rimossa la CTA Diventa socio, Soci spostato in fondo al menu e distinto con sfondo chiaro e bordo oro anche su mobile. Sottomenu desktop allineato a destra per rimanere nel viewport. Aggiunta la voce nativa Servizi dopo Corsi; Seguici, Contatti e i due figli di Soci conservati. Collaudo locale a 1120/390/320 px e remoto a 1120/390 px, nessun overflow; CSS pubblico identico alla sorgente, noindex e contenuto principale Home conservati.

## 9 dicembre 2026 — Menu Soci e sezione Home

Tema 1.6.177 pubblicato su Aruba. Nuovo menu Soci con Vantaggi e iscrizione e Convenzioni per i soci; Seguici e Contatti restano al primo livello. Home con due schede dedicate verso le pagine native, visibili solo se pubbliche senza password. Riutilizzata `/unisciti-a-noi/`, con quote conservate; nuova `/convenzioni/`, che distingue locali associati nazionali e accordi locali senza anticipare condizioni non confermate. Verifiche desktop/mobile e anonime superate; contenuti preesistenti della Home invariati salvo versione asset.

## 8 dicembre 2026 — Griglia uniforme automatica nel Blog

Tema 1.6.176 pubblicato su Aruba: tutte le gallerie degli articoli, nuove ed esistenti, hanno miniature quadrate su tre colonne desktop e due mobile, compresa l’ultima riga. Vale anche senza stile assegnato al blocco e per le gallerie shortcode. Foto intere nell’ingrandimento, ordine e contenuti conservati; nessun risalvataggio degli articoli. Collaudo locale e remoto sul racconto degli Spumanti Italiani, test delle gallerie e confronto anonimo dei contenuti superati.

## 22 novembre 2026 — Focus iniziale nel campo di ricerca

Tema 1.6.163 pubblicato su Aruba su autorizzazione esplicita: aprendo Cerca dalla Home o dall’intestazione, la pagina vuota assegna il focus al campo tramite `autofocus` HTML nativo, anche senza JavaScript. Attributo assente quando il testo della ricerca è già compilato. Verificati in locale e su Aruba il click dalla Home, il focus effettivo e la scrittura senza altri clic con aggiornamento dei risultati; controllo anonimo dell’attributo nelle due condizioni, noindex e assenza di nuovi errori console. Core invariato a 1.3.67, nessun salvataggio editoriale. Pacchetto, rollback tema 1.6.162 e screenshot in `.local-deployment/release/search-autofocus-2026-11-22/`.

## 22 novembre 2026 — Parole intere prima delle sottostringhe nei risultati

Core 1.3.67 pubblicato su Aruba, tema invariato a 1.6.162. Ordine globale: frase completa, numero di termini interi, pertinenza nativa, data/ID. La parola “Nicole” nel testo precede “vinicole” anche nel titolo; le sottostringhe restano nei risultati. Punteggi applicati prima della paginazione, mantenendo intatti i filtri della query principale, totale e visibilità; titolo/corpo visibili, luoghi e dati pubblici generati, senza attributi HTML. Gestite anche le ricerche con soli termini esclusi, ordinate per data senza espressione nativa vuota. Test con 28 risultati su tre pagine, accenti, parole nel corpo, frasi, luoghi/Contatti ed esclusioni superati; regressioni Non elencato superate. Su Aruba i tre risultati che citano Nicole precedono gli altri quattro, stessi URL e totale, anche anonimamente e con filtro Blog. Lettura veloce dei potenziali candidati pubblici senza duplicare i join di visibilità, dopo verifica delle versioni intermedie 1.3.65/66 sulle query generiche; ricerca vino circa 3,6 s contro 7,1 s della versione intermedia, allineata alla misura della ricerca nativa sullo stesso ambiente. Regola generale, esempi soltanto nei test. Nessun salvataggio editoriale o migrazione; pacchetto, rollback Core 1.3.64 e prove in `.local-deployment/release/search-word-ranking-2026-11-22/`.

## 22 novembre 2026 — Anteprime di ricerca più pertinenti

Tema 1.6.162 pubblicato su Aruba: la frase completa ha precedenza anche senza virgolette; in alternativa si preferiscono passaggi con più termini vicini e parole intere rispetto a sottostringhe in altri nomi. Le ricerche parziali restano disponibili quando non esiste una parola intera. Il caso “Sauro Bini” sulla pagina Delegazione ora mostra ed evidenzia il nome completo, senza fermarsi su Dubbini. Test locali estesi superati e verifica anonima/browser su Aruba completata; contenuto e data di modifica della pagina invariati, nessun nuovo errore console e noindex conservato. Core invariato a 1.3.64. Pacchetto, rollback tema 1.6.161 e screenshot in `.local-deployment/release/search-match-priority-2026-11-22/`.

## 22 novembre 2026 — Ricerca globale pubblicata su Aruba

Core 1.3.64 e tema 1.6.161: accesso Cerca nell’intestazione e ricerca unificata di Eventi, Blog, Corsi e pagine istituzionali, con filtro per tipo e risultati a lista. Ricerca in titolo/corpo e luoghi pubblici, precedenza ai titoli, date pertinenti e dodici risultati per pagina. Estratti contestuali ed evidenziazione dei termini in titolo, luogo e testo, con corrispondenze senza distinzione di accenti/maiuscole e output HTML protetto. Ricercabili anche i nomi nei dati pubblici generati di Contatti, letti dalla configurazione condivisa. Esclusi allegati, contenuti non pubblici o non elencati e le pagine Servizi/Percorso ancora tenute raggiungibili solo tramite URL. Aggiornamenti automatici, reset e paginazione riusano il miglioramento degli archivi senza ricaricare la pagina; fallback GET nativo. Aggiornamento nativo prima del Core e poi del tema. Verificati ricerca anonima, persone/pagine, aggiornamenti automatici, seconda pagina, reset e indicazione del tipo selezionato a ricerca vuota; rimosso il blocco introduttivo. Controlli da 320 a 1280 px senza overflow o sovrapposizioni nell’intestazione; nessun nuovo errore console e noindex conservato. Confronto di 576 contenuti pubblici invariato per testo, titoli, date, stato, copertine, categorie e URL, normalizzando solo gli ID effimeri delle gallerie/immagini WordPress. Asset remoti identici alle sorgenti; nessuna migrazione o modifica editoriale. Pacchetti, rollback Core 1.3.63/tema 1.6.159 e prove in `.local-deployment/release/global-search-2026-11-22/`.

## 14 novembre 2026 — Effetti delle icone Come seguirci, tema 1.6.153

Mantenuti soltanto i quattro effetti brevi su mouse/focus nella Home: puntini WhatsApp, riflesso Instagram (1,6 secondi), alone Facebook e apertura della busta Newsletter. Icone complete al caricamento, nessun disegno iniziale, observer o timer di avvio. SVG e Web Animations native senza nuovo runtime; testi, card e link restano fermi. Supporto tastiera, touch senza hover, movimento ridotto e pulizia su scheda nascosta/pagehide; protezione dalle promesse annullate. Header/footer e pagina Seguici invariati. Pubblicato il tema nativamente su Aruba; verificati tutti e quattro gli effetti, nessun ingresso automatico o errore console. Test dedicati superati, asset remoti identici alle sorgenti, testi e link Home preservati, Seguici/percorso e noindex invariati. Pacchetto, rollback 1.6.150 e prove in `.local-deployment/release/follow-hover-2026-11-14/`.

## 14 novembre 2026 — Percorso sommelier pubblicato su Aruba

Aggiornato nativamente il tema 1.6.150 e creata la pagina 3926 `/diventare-sommelier/`, con contenuto approvato a blocchi e foto 223 già in Libreria. Accesso diretto, senza voci di menu o richiami da Home/Corsi/La FISAR. Testi, link e immagini del corpo preservati; editor nativo salvato e riaperto. Sequenza illustrata, stato finale e ripetizione esplicita verificati nel browser. Home, Corsi, La FISAR e pagine precedenti invariati, noindex conservato, nessun URL localhost. Pacchetto, rollback 1.6.149 e confronti in `.local-deployment/release/training-journey-2026-11-14/`. Nessun import del database locale o aggiornamento del Core.

## 13 novembre 2026 — Prova locale del percorso animato, tema 1.6.150

Preparata una sequenza illustrata sui tre livelli nella pagina locale `/diventare-sommelier/#tre-livelli`: calice, territori e abbinamento si disegnano progressivamente e vengono collegati da una linea dorata. Riproduzione unica all’entrata in viewport, fermo finale e pulsante per rivederla. Runtime Clayzo originale 0.3.21 già nel tema, importato solo quando necessario; fallback SVG e rispetto del movimento ridotto. Contenuto e database invariati: inserimento sul rendering della lista nativa. Sorgente riproducibile in `tools/training-animation/`. Aruba resta al tema 1.6.149 e la pagina non è pubblicata sul server.

## 13 novembre 2026 — Tipografia uniforme Poppins, tema 1.6.149

Motto della Home e della Carta dei Valori uniformati a Poppins, insieme a citazioni e stili editoriali residui nel frontend e nel canvas dell’editor. Rimosso Cormorant, relativo caricamento e preload. Il preset storico `fisar-heading` resta come alias Poppins per compatibilità con eventuali blocchi salvati; titoli globali WordPress allineati a Poppins 500. Nessuna modifica ai testi.

## 13 novembre 2026 — Calice stabile e movimento nel liquido, tema 1.6.148

Eliminato lo scambio immagine/canvas a ogni oscillazione: dopo il primo frame il renderer resta visibile anche a riposo, senza animazione continua. Preparazione alla dimensione finale, render serializzati e pixel conservati tra replay. Muovere il mouse di almeno 4 px dentro il liquido può riattivare l’oscillazione terminata, senza dover uscire; il movimento già attivo o in pausa non viene riavviato. Ampiezza originale e animazioni delle foto invariate. Test dedicati del calice, test del carosello e sintassi JavaScript superati.

## 13 novembre 2026 — Oscillazione al passaggio sul vino, tema 1.6.147 su Aruba

Aggiunta una zona invisibile ritagliata sul solo liquido del calice: con il mouse riattiva la stessa oscillazione leggera, dopo che la precedente è terminata. Permanenza nello stesso punto, animazione già attiva o in pausa non la riavviano; uscita e nuovo ingresso consentono una nuova riproduzione. Su touch e con movimento ridotto l’area è inerte. Vetro, marchio, stelo, ingresso iniziale e cambi delle foto invariati. La zona viene rimossa insieme al canvas nella pulizia della pagina.

Pubblicato il solo tema tramite aggiornamento nativo. Verificati in locale e su Aruba avvio, ritorno statico, assenza di ripetizione durante la permanenza e riattivazione al nuovo ingresso; nessun errore/warning osservato. Asset remoti confrontati con le sorgenti, corpo Home e noindex conservati. Test del carosello e sintassi JavaScript superati; pacchetto, rollback 1.6.146 e prove in `.local-deployment/release/hero-wine-hover-2026-11-13/`.

## 13 novembre 2026 — Oscillazione soltanto all’apertura, tema 1.6.146 su Aruba

Il vino si muove soltanto durante l’ingresso iniziale della Home. I cambi delle fotografie, automatici, manuali o da tastiera, mantengono il calice statico; A e B delle foto restano invariati. Test del carosello aggiornato con verifica esplicita dell’unico avvio. Aggiornamento nativo del solo tema, contenuto Home e noindex conservati; pacchetto, rollback 1.6.145 e prove in `.local-deployment/release/hero-wine-once-2026-11-13/`.

## 13 novembre 2026 — Home con ingresso e cambio delle foto, tema 1.6.145 su Aruba

Integrate le varianti approvate: A all’apertura (le fotografie si compongono nell’album) e B ai cambi (sostituzione una foto alla volta), mantenendo i quattro gruppi nativi e gli intervalli di sei secondi. Piccola oscillazione del vino dalla prima prova, per 4,8 secondi, con ritorno al calice statico; nessun riempimento o impulso amplificato. L’effetto è separato e disattivabile con `fisar_cdj_hero_wine_enabled`. Controlli standard del carosello preservati; selettori, cursore, iframe e caselle della prova non distribuiti.

Clayzo WebGL 0.3.21 originale e licenze inclusi nel tema; import dinamico solo su desktop con movimento consentito e calice disponibile. Fallback all’immagine nativa in caso di indisponibilità del motore. Pausa/ripresa, interruzioni, movimento ridotto, layout stretti e singolo gruppo verificati; ritorno da cache e pulizia delle animazioni gestiti. Sorgente del solo documento approvato in `tools/hero-animation/`.

Aggiornamento nativo del solo tema su Aruba, Core invariato a 1.3.52. Confronto delle pagine anonime: contenuto Home invariato salvo gli attributi di caricamento del vino, Corsi identico nel corpo, root precedente identica; noindex conservato. Verificati asset, console, fotografie senza duplicati e responsive locale/remoto. Pacchetto, rollback 1.6.144, confronti e screenshot in `.local-deployment/release/hero-motion-2026-11-13/`. Server della prova arrestato e cartella dell’esperimento rimossa nel Cestino recuperabile, conservando sorgenti di produzione e backup. Nessun import DB o modifica editoriale.

## 12 novembre 2026 — Corsi annullati inclusi nell’archivio, Core 1.3.52 su Aruba

I corsi annullati pubblicati compaiono nell’archivio, nelle ricerche e nei filtri con la stessa dicitura **In archivio** degli altri corsi storici, anche se hanno date future o mancanti. Restano esclusi dai corsi attivi, con iscrizioni e offerte disattivate; checkbox e indicazione nell’elenco amministrativo conservate. Nessuna nuova etichetta pubblica, riscrittura dei testi o modifica ai dati editoriali.

Aggiornamento nativo del solo Core su Aruba; tema invariato a 1.6.144. Il corso Ancona febbraio 2026 ricompare nell’archivio, che torna a 63 risultati. Test annullamenti, archivio e filtri superati, sintassi PHP e pacchetto verificati. Rollback Core 1.3.51 e prove in `.local-deployment/release/course-archive-inclusion-2026-11-12/`.

## 11 novembre 2026 — Corsi annullati e stato In archivio, Core 1.3.51 e tema 1.6.144 su Aruba

Aggiunta la checkbox **Corso annullato** nel riquadro Durata del corso: conserva la scheda, esclude gli elenchi e le ricerche pubbliche prima di conteggi/paginazione e chiude iscrizioni/offerte. Flag reversibile, protetto e preservato dai salvataggi di editor precedenti; visibile nell’elenco amministrativo, senza avviso pubblico di annullamento. Stato di pubblicazione e singoli URL non modificati. Corsi storici etichettati **In archivio** nelle card, nel dettaglio e nel pannello finale, con testo neutro; sezione pubblica Corsi passati.

Aggiornamento nativo dei componenti su Aruba e corso Ancona previsto dal 17 febbraio 2026 (3855) contrassegnato come annullato. Il confronto WXR rileva il solo nuovo flag sul corso: contenuti, calendari, quote, copertina e altri record invariati. Superati test dedicato, regressioni archivio/filtri e lint PHP. Pacchetti, rollback Core 1.3.50/tema 1.6.140, WXR e verifiche in `.local-deployment/release/course-cancellation-2026-11-11/`; nessun import DB o pubblicazione della pagina formativa ancora in revisione locale.

## 11 novembre 2026 — Percorso sommelier accessibile dal solo URL, in locale

Durante la revisione editoriale rimossi il richiamo dall’archivio Corsi e il collegamento dalla pagina La FISAR, nella quale è stato ripristinato il riferimento nazionale precedente. La nuova pagina resta pubblica nel solo ambiente locale e invariata nel contenuto, accessibile direttamente a `/diventare-sommelier/`. Nessuna voce di menu o richiamo Home; verificati anche gli altri contenuti locali. Tema locale **1.6.142**, Aruba invariata a 1.6.140.

## 10 novembre 2026 — Percorso per diventare sommelier, prima versione locale

Preparata la pagina nativa `/diventare-sommelier/`: tre livelli ed esame finale, C&D come passaggio propedeutico, percorsi distinti per Relatore, Degustatore ufficiale, Direttore di corso e tecnica di servizio. Domande frequenti e rimandi ai corsi attivi/Contatti; sintesi basata sulle pagine FISAR, con fonti consultabili e senza trasferire prezzi, calendari o requisiti particolari di altre Delegazioni. Fotografia già presente nella Libreria media.

Tema locale **1.6.141**: stile coerente con le pagine associative e collegamento discreto nell’archivio Corsi, solo per pagina pubblica senza password. In La FISAR locale sostituito il solo rimando formativo nazionale con la nuova pagina; menu e Home invariati. Contenuti modificabili a blocchi nativi, sorgente e riferimenti in `docs/sources/percorso-sommelier*`. Preparazione e prove locali in `.local-deployment/release/training-path-2026-11-10/`; Aruba resta al tema 1.6.140.

## 10 novembre 2026 — Servizi accessibile dal solo URL, tema 1.6.140 su Aruba

Sospesi i punti di ingresso della pagina durante la revisione: rimosse le voci dai menu principale/footer e il richiamo dalla Home. La pagina pubblica `/servizi/` conserva contenuto, copertina e URL; il riferimento al responsabile in Contatti resta e non rimanda alla pagina. Il componente Home è conservato per una futura riattivazione.

Pubblicazione nativa e accesso diretto verificati su Aruba, Home/Contatti senza rimandi e menu pubblici aggiornati; noindex conservato. Rollback e prova visiva in `.local-deployment/release/services-unlisted-2026-11-10/`.

## 10 novembre 2026 — Pagina Servizi, Core 1.3.50 e tema 1.6.139 su Aruba

Prima versione di Servizi sommelier pubblicata come pagina WordPress nativa: feste, sagre, iniziative in cantina, degustazioni ed eventi aziendali, modalità organizzative e racconti di Staffolo, Slow Wine Fair e Merano. Riutilizzate quattro immagini esistenti, conservando il credito Michele Purin. Aggiunti voce principale/footer e richiamo condizionale in Home; pulsanti verso il nuovo riquadro del Responsabile Servizi in Contatti, con nome/email nella configurazione condivisa del plugin.

Verificati locale e Aruba su sei larghezze da 320 a 1280 px, immagini, allineamento racconti, menu, metadati social e percorso dei pulsanti. Nessun overflow; dati e HTML dei precedenti riquadri Contatti preservati, noindex conservato. Pagina salvata e pubblicazione verificata; il canvas visuale Gutenberg nel browser integrato resta vuoto, quindi il controllo editoriale si basa su codice nativo e risultato pubblico. Aggiornamento nativo dei pacchetti, senza import DB; rollback e prove in `.local-deployment/release/services-page-2026-11-10/`.

## 10 novembre 2026 — Anteprime automatiche dei link, tema 1.6.138 su Aruba

Open Graph per Home, pagine, Eventi, Corsi e Blog: titolo corrente, descrizione nativa o testo originale abbreviato, copertina editoriale oppure immagine istituzionale con logo. Aggiornamento automatico anche per nuovi contenuti, senza nuovi campi o modifiche ai testi salvati. Test locali su creazione/modifica e contenuti non pubblici, confronto di sette pagine Aruba con contenuti/robots invariati.

## 10 novembre 2026 — Barre bordò più compatte, tema 1.6.137 su Aruba

Ridotti padding verticale e distanze sotto il titolo nelle intestazioni principali bordò, mantenendo le dimensioni del testo. Corsi, Eventi e Blog passano da circa 198 a 164 px su desktop; stessa regola nelle altre pagine con intestazione bordò. Verificati desktop/mobile, titoli lunghi e pagine senza sottotitolo; contenuti e noindex invariati.

## 10 novembre 2026 — Titoli più vicini al contenuto, tema 1.6.136 su Aruba

Spazio superiore ridotto a 24 px per intestazioni e sezioni delle pagine Corsi, Eventi e Blog, come negli Eventi conclusi. Verificati desktop e mobile senza overflow; HTML dei contenuti, filtri e noindex invariati.

## 10 novembre 2026 — Archivio Corsi senza nota introduttiva, tema 1.6.135 su Aruba

Rimossa la nota sulla ricostruzione dello storico: i filtri seguono direttamente il titolo Corsi conclusi. Eliminati i soli stili inutilizzati; nota della Carta dei Valori conservata. Lint PHP e confronto Aruba completati: corsi attivi, risultati, filtri e noindex invariati, 63 corsi storici disponibili.

## 10 novembre 2026 — Copertina predefinita Corsi Sommelier, tema 1.6.134 su Aruba

Fotografia generica fornita dalla Delegazione, mostrata automaticamente nelle nove edizioni Sommelier prive di copertina: miniatura quadrata nell’elenco, immagine intera nel dettaglio. Le locandine editoriali hanno precedenza; minicorsi e corsi tematici esclusi. Nessuna assegnazione nel database. WebP ottimizzato senza interpolazione, provenienza e originale conservati. Lint PHP, verifica locale e Aruba desktop/mobile completati; testi, URL e immagini preesistenti delle 37 card invariati. Core invariato a 1.3.49.

## 10 novembre 2026 — Filtri dell’archivio Corsi, Core 1.3.49 e tema 1.6.133

L’archivio dei corsi conclusi dispone di ricerca in titolo, corpo, città, sede e indirizzo; filtri combinabili per anno dell’edizione, tipologia e città, senza mese. Le edizioni con solo anno restano ricercabili e i corsi attivi non vengono filtrati. Risultati 12/24/36/48 per pagina, conteggio, reset e paginazione con aggiornamento parziale e cronologia come Blog/Eventi. Nessuna modifica ai dati editoriali. Test WordPress dedicati e regressioni archivio Corsi/Blog/Eventi/JavaScript superati; collaudo responsive locale e Aruba completato. Pubblicazione nativa verificata sulle 36 schede storiche: copertura completa 12/12/12 e 24/12, corso attivo e card invariati, noindex conservato.

## 7 novembre 2026 — Allineamento schede Blog, tema 1.6.111 su Aruba

Nell’archivio Blog i titoli di diversa lunghezza sfalsavano date ed estratti. Le schede ora condividono le righe di contenuto tramite CSS subgrid da 38rem: titoli completi, date, estratti e collegamenti allineati per riga, senza altezze fisse. Home indipendente, mobile a colonna singola e fallback flex preservati. Verificate dieci schede a 1280, 768 e 390 px, in anteprima locale e su Aruba: allineamento entro un pixel, nessun overflow o errore console osservato. HTML del contenuto del Blog identico prima/dopo. Aggiornamento nativo del solo tema; rollback 1.6.110 e prove in `.local-deployment/release/blog-card-alignment-2026-11-07/`.

## 7 novembre 2026 — Galleria uniforme dei racconti, tema 1.6.110 su Aruba

Nuovo stile nativo facoltativo della Galleria: miniature quadrate su tre colonne desktop/due mobile, ultima riga della stessa misura e priorità ai volti nelle immagini verticali. La cornice ritaglia la miniatura mantenendo le dimensioni proporzionate dell’immagine per il lightbox WordPress: le foto ingrandite restano intere, senza un visualizzatore aggiuntivo. Stile applicato al solo racconto dei vini giapponesi, con testo, foto ad alta risoluzione e metadati preservati. Copertina impostata sulla prima foto della galleria e data dell’articolo allineata al resoconto Facebook del 12 ottobre 2026, ore 20:39. Recuperato anche il resoconto Instagram tramite accesso personale e verificato il collegamento pubblico “Guarda il racconto su Instagram”. Verificati quadrati di tutte le dieci miniature, foto orizzontale/verticale, mobile e assenza di overflow/errori console; tema aggiornato nativamente, plugin invariato a 1.3.40. Rollback 1.6.108 e contenuto precedente conservati in `.local-deployment/release/photo-grid-2026-11-07/`; nessun import DB.

## 6 novembre 2026 — Racconti degli Eventi, Core 1.3.40 e tema 1.6.108 su Aruba

Gli Articoli hanno Evento collegato e URL facoltativi Facebook/Instagram. L’Evento trova automaticamente tutti i racconti pubblici e mostra Leggi il racconto / Leggi i racconti; l’Articolo rimanda all’Evento e usa le diciture Guarda il racconto su Facebook / Instagram. Nessun doppio salvataggio dell’Evento; bozze, privati, programmati, cestinati e contenuti protetti non compaiono nei rimandi pubblici.

Test WordPress per salvataggi autorizzati, nonce, campi omessi, sanitizzazione, pubblicazione, cambio relazione, rimozione e più racconti; regressione editor/riassunto superata. Controllo browser desktop/mobile, nessun overflow o errore console osservato. Rilascio nativo su Aruba con rollback e WXR prima/dopo; 155 contenuti precedenti invariati. Primo racconto sui vini giapponesi dell’8 ottobre 2026 con testo e dieci foto Facebook, inizialmente in bozza, poi pubblicato su richiesta dell’utente: CTA nell’Evento verificata senza modificarlo. Instagram da completare quando sarà disponibile l’accesso. Nessun import DB, aggiornamento core o modifica alla root precedente.

## 27 ottobre 2026 — Correzione anteprima WhatsApp pubblicata su Aruba, plugin 1.3.39

Aggiornato nativamente il solo plugin dalla 1.3.38 alla 1.3.39. Versione attiva e script remoto verificati; nell’evento “Visita alla cantina Edoardo Dottori” il nome dell’azienda è in grassetto anche dopo l’apostrofo, senza modificare o salvare l’evento. Console senza errori osservati, dialog senza overflow desktop. Home e root identiche prima/dopo, noindex HTTP/meta conservati. Nessun import DB, modifica al tema o invio WhatsApp; rollback 1.3.38 verificato e conservato. Prove in `.local-deployment/release/whatsapp-apostrophe-2026-10-27/`.

## 27 ottobre 2026 — Anteprima WhatsApp dopo apostrofo, plugin 1.3.39 locale

Il parser dell’anteprima riconosce grassetto e corsivo anche accanto ad apostrofi semplici o tipografici, per esempio `l'*Azienda Agricola Edoardo Dottori*`. Il testo da copiare resta identico; nessuna modifica al contenuto dell’evento o alla generazione PHP. Test di regressione con titolo, apostrofi, citazioni, corsivo, testo non formattato e copia invariata. Verificato l’esempio nel browser locale modificando solo il messaggio temporaneo, senza salvare l’evento; console senza errori osservati, sintassi JS/PHP regolare. Solo locale; Aruba resta alla 1.3.38.

## 27 ottobre 2026 — Generatore WhatsApp pubblicato su Aruba, plugin 1.3.38

Aggiornato il solo plugin nell’anteprima tramite caricamento e sostituzione nativi WordPress, dalla 1.3.34 alla 1.3.38. Versione attiva e asset CSS/JS verificati; generazione provata sull’evento “Alla scoperta dei vini giapponesi” senza modificare o salvare contenuti, con titolo maiuscolo, scadenza senza anno e diciture lista d’attesa/contatti approvate. Console senza errori osservati, dialog senza overflow desktop; endpoint anonimo negato, archivio/dettaglio HTTP 200. Home e root pubblica identiche prima/dopo, noindex HTTP/meta conservati. Tema invariato a 1.6.107; nessun import DB, reimport demo, invio WhatsApp o modifica a media/menu. Pacchetto precedente 1.3.34 verificato e conservato per rollback; prove in `.local-deployment/release/whatsapp-generator-2026-10-27/`.

## 27 ottobre 2026 — Esempi editoriali WhatsApp nella documentazione

I tre TXT originali spostati dalla root a `docs/sources/whatsapp/`, senza modificarne il contenuto. Collegati nell’indice delle sorgenti e distinti dalle specifiche correnti del generatore; nessuna modifica al sito o al deploy.

## 27 ottobre 2026 — Diciture prenotazioni WhatsApp, plugin 1.3.38 locale

Scadenza tutta maiuscola senza anno, mantenendo completa la data dell’evento. Contatti sempre sotto “INFO E PRENOTAZIONI”, anche per la lista d’attesa; stato “SOLD-OUT - LISTA D’ATTESA” e scadenza ordinaria con suffisso “(LISTA DI ATTESA)”. Test dedicati per entrambe le varianti. Solo generatore locale, nessuna modifica al frontend o ai contenuti Aruba.

## 27 ottobre 2026 — Testo WhatsApp e dialog essenziale, plugin 1.3.37 locale

Titolo evento in maiuscolo Unicode, etichetta “Posizione” e icona web nel richiamo finale. Il generatore ignora eventi e scadenze trascorsi, preservando sold-out/lista d’attesa espliciti e accessi online nascosti; opzione dedicata nelle API condivise, disattivata per default, senza modificare il sito pubblico o i dati. Avviso modifiche non salvate senza istruzioni di formattazione; rimossi messaggio “pronto” e nota finale ridondante. Solo locale, Aruba invariato.

Test PHP/JS dedicati e regressioni editor/ritrovo/carosello superati, con verifica delle regole temporali pubbliche invariate. Browser desktop/mobile: avviso essenziale, istruzioni ripristinate alla riapertura senza modifiche, nessun overflow o errore console osservato; Escape regolare. Lint e HTTP regolari; rimosse le sole due bozze create per il collaudo, nessun contenuto reale modificato.

## 27 ottobre 2026 — Affinamenti generatore WhatsApp, plugin 1.3.36 locale

Funzione spostata in una sezione autonoma finale, anche con ordine personale dei riquadri. Avviso bloccante per eventi nuovi, modifiche non salvate o salvataggi pendenti: controllo nativo del documento e confronto dei campi aggiuntivi, comprese note visuali e contatti dinamici. Il salvataggio riuscito aggiorna l’istantanea senza refresh, autosave/errori non la azzerano. Rimossa la rigenerazione interna: chiusura e riapertura rinnovano il testo. Nessuna riga vuota dopo i titoli di sezione del corpo; link finale introdotto da “TROVI I DETTAGLI ANCHE SUL SITO”. Solo locale; Aruba invariato.

Test PHP/JS e regressioni editor/ritrovo superati; collaudo browser di avviso su data e note, salvataggio della sola bozza di prova e riapertura con dati aggiornati senza refresh. Desktop/mobile senza overflow, Escape/focus e console regolari. Fixture rimosse; contenuti reali non salvati.

## 27 ottobre 2026 — Generatore messaggio WhatsApp Eventi, plugin 1.3.35 locale

Pulsante nel riquadro Dettagli dell’evento con dialog modale, testo modificabile, anteprima di grassetto/corsivo, copia e rigenerazione. Struttura standard ispirata ai tre esempi editoriali ora conservati in `docs/sources/whatsapp/`; titoli, paragrafi, elenchi, enfasi e link convertiti in formato WhatsApp. Dati salvati, API funzionali esistenti e regole coerenti su quote/ritrovo/scadenze/stati; nessun salvataggio, pubblicazione o invio automatico. Endpoint autenticato protetto da nonce/autorizzazione sul singolo Evento; accesso online nascosto non esportato. Anteprima testuale sicura, senza HTML interpolato o esecuzione dei contenuti.

Test PHP/JS dedicati e regressioni editor/ritrovo/carosello superati, incluse generazione read-only e autorizzazioni. Prova browser locale su bozza dedicata: copia con marcatori, modifica/rigenerazione, Escape/focus, desktop 1280, tablet 768 e mobile 390 px senza overflow; console senza errori osservati. HTTP regolare, richieste anonime negate. Bozze temporanee rimosse, nessuna modifica ai contenuti reali. Solo locale, Aruba invariato; esempi originali conservati senza modifiche.

## 26 ottobre 2026 — Correzione WhatsApp pubblicata su Aruba, plugin 1.3.34

Aggiornato nativamente il solo plugin nell’anteprima. Versione attiva e asset JS/CSS verificati; editor Evento aperto e ricaricato senza salvarlo: un solo contatto compilato, nessun riquadro vuoto aggiuntivo. Console senza errori osservati; Home e root identiche prima/dopo, noindex conservato. Tema, contenuti e database non trasferiti. Pacchetto 1.3.33 verificato e conservato per rollback.

## 26 ottobre 2026 — WhatsApp senza riquadro vuoto aggiuntivo, plugin 1.3.34 locale

Negli editor Eventi e Corsi compaiono solo i contatti già salvati; un altro riquadro si apre tramite “Aggiungi contatto WhatsApp”. La riga vuota di fallback è riservata a `noscript`, fuori dall’elenco interattivo, e l’indice dei nuovi contatti parte dal numero di quelli esistenti. Nessuna modifica ai dati o alle regole di salvataggio. Test d’integrazione per zero/uno/più contatti nei due editor, prova browser di aggiunta/rimozione (anche dell’ultimo) e refresh senza salvare contenuti reali; bozze di collaudo rimosse. Sintassi PHP/JS regolare. Solo locale, nessun deploy Aruba.

## 26 ottobre 2026 — Editor pubblicati su Aruba, plugin 1.3.33 e tema 1.6.107

Aggiornamento nativo dei due componenti nell’anteprima, inclusi i miglioramenti Eventi della 1.3.32. Conservati export editoriale e pacchetti precedenti verificati per rollback. Versione plugin attiva e nuovi pannelli Corsi/Articoli verificati nell’admin remoto senza salvare i contenuti aperti; CSS remoti identici ai locali. Home invariata salvo versione delle risorse, root pubblica identica, noindex HTTP/meta conservati; archivi e font HTTP 200. Nessun import DB, reimport demo, modifica a contenuti/media/menu o aggiornamento del core.

## 26 ottobre 2026 — Editor Corsi e Articoli, plugin 1.3.33 e tema 1.6.107 locale

Corsi con sezioni distinte per percorso/direzione, durata, quota, dotazione, tesseramento e promozione; date compatte affiancate, note d’iscrizione separate e calendario diviso fra import facoltativo e tabella modificabile. Nomi dei campi, meta, importazione e salvataggi invariati. Articoli con un riquadro per breve descrizione nativa e indicazioni su immagine principale e Galleria, senza nuovi campi duplicati. Scala del canvas condivisa da Eventi, Corsi e Articoli in `editor-content.css`, eliminando le due copie specifiche recuperabili da Git.

Test d’integrazione su bozze dedicate e test del collegamento al Riassunto superati; provati inserimento, ricaricamento e svuotamento nell’editor con blocchi del testo invariati. Pannelli verificati a 1280, 768 e 390 px, date a capo su mobile, calendario con scorrimento interno e nessun overflow della pagina. Il browser integrato non rendeva il canvas Gutenberg (già vuoto prima dell’intervento): verifiche visive limitate ai pannelli, non certificano il rendering del testo nel canvas. Sintassi PHP/JS, test carosello e HTTP di sito/CSS/font regolari. Bozze di prova rimosse, contenuti esistenti non salvati; nessun deploy Aruba.

## 26 ottobre 2026 — Editor Eventi più leggibile, plugin 1.3.32 locale

Orari spostati sotto il luogo effettivo; ritrovo subito dopo il relativo riquadro anche con ordine personale già memorizzato, tramite filtro di sola lettura. Titoli dei riquadri più grandi delle sottosezioni e dei campi. Separati WhatsApp, altri canali, scadenza e note; data compatta prima del tipo di termine nella stessa riga adattiva. Aiuti senza gergo tecnico e breve descrizione dichiarata facoltativa, con comportamento degli estratti corretto. Campi e salvataggi invariati; nessuna modifica al sito pubblico o ad Aruba. I miglioramenti ai gruppi condivisi e ai titoli si applicano anche all’editor Corsi.

Collaudo nell’editor locale autenticato a 1280, 822 e 390 px, senza salvare l’evento: titoli principali 20 px, sottosezioni 16 px, data 192 px affiancata al tipo su desktop e a capo su mobile, nessun overflow. Regola dei titoli resa specifica per prevalere sugli stili nativi WordPress. Test d’integrazione su ordine, gruppi, aiuti e salvataggi superati.

## 26 ottobre 2026 — Ritrovo Eventi pubblicato su Aruba

Aggiornamento nativo del plugin Core a 1.3.31 e del tema a 1.6.106 nell’anteprima. Verificati versioni attive, nuovo riquadro e inizio facoltativo nell’editor remoto senza salvare l’evento aperto. Home, archivio e dettaglio esistente invariati salvo versione asset/spaziatura del markup; root identica, CSS remoto uguale al locale, noindex conservato. Pacchetti precedenti conservati; nessun import DB, reimport demo o modifica a contenuti/media/menu. I tre eventi creati per il collaudo sono rimasti solo locali e sono stati rimossi.

## 26 ottobre 2026 — Ritrovo Eventi, plugin 1.3.31 e tema 1.6.106 locale

Gruppo editoriale facoltativo per ora, luogo/indirizzo/località/Maps del ritrovo e indicazioni sugli spostamenti, indipendente dai dati effettivi dell’evento. Riepilogo e informazioni pratiche distinguono il ritrovo da luogo/orari dell’evento; card con “Ritrovo:” quando disponibile. Ora inizio non obbligatoria se ignota; nessuna duplicazione o migrazione degli eventi esistenti. Nuovi meta sanitizzati, salvataggi protetti da nonce/autorizzazioni e marker; ritrovo nascosto negli eventi solo online senza cancellarne i dati. Test d’integrazione locale e responsive; pubblicazione Aruba documentata separatamente a rilascio completato.

## 26 ottobre 2026 — Tema 1.6.105 pubblicato su Aruba

Aggiornato il solo tema dell’anteprima con l’indice Valori senza separatori e frecce, disposto in due colonne indipendenti (1–4 e 5–7), una sola su mobile. Pacchetto precedente 1.6.102 verificato contro il CSS remoto e conservato per rollback. Verificati CSS identico al locale, responsive desktop/tablet/mobile senza overflow e noindex preservato; resto della Home e sito alla radice identici prima/dopo. Nessun import DB o aggiornamento di contenuti, media e plugin.

## 26 ottobre 2026 — Colonne Valori indipendenti, tema 1.6.105 locale

Separati i due gruppi dell’indice Home: il ritorno a capo del punto 2 non aumenta più la distanza tra i punti 6 e 7. Invariati contenuti, link e ordine verticale; su mobile i gruppi formano una colonna continua. Solo locale, nessuna modifica ad Aruba o al database.

## 26 ottobre 2026 — Indice Valori per colonne, tema 1.6.104 locale

Rimosse le frecce decorative dai sette link della Home. Lettura verticale: punti 1–4 nella prima colonna e 5–7 nella seconda; colonna unica 1–7 sui formati stretti. Conservati ordine DOM/tastiera, icone, sottolineature e destinazioni. Solo locale, nessuna modifica ad Aruba o al database.

## 26 ottobre 2026 — Indice Valori senza separatori, tema 1.6.103 locale

Rimosse le linee tra i sette punti della Carta dei Valori nella Home. Icone, numerazione, link sottolineati e spaziature conservati. Solo locale, nessuna modifica ad Aruba o al database.

## 26 ottobre 2026 — Tema 1.6.102 pubblicato su Aruba

Aggiornamento nativo del solo tema nell’anteprima: nuova immagine della Carta, fascia Home compatta con sette titoli numerati e link ai capitoli. Conservati export editoriale e pacchetto rollback 1.6.99, verificato sul CSS remoto prima del rilascio. Asset pubblicati identici ai locali; confronti HTML confermano il resto della Home, il testo della Carta e il vecchio sito alla radice invariati. Noindex HTTP/meta preservati; nessun import DB, reimport demo o aggiornamento plugin.

## 25 ottobre 2026 — Carta in Home come indice, tema 1.6.102 locale

Fascia Valori accorciata: una frase introduttiva e sette titoli con icone, numerati da 1 a 7 come nella Carta, senza descrizioni. Ogni titolo è un link nativo all’ancora del capitolo nella Carta; aggiunto “Chi siamo”, titoli allineati al documento e CTA “Leggi la Carta dei Valori completa”. Link riconoscibili senza hover, righe cliccabili e griglia responsive compatta. Immagine generata approvata conservata; documento completo e database invariati. Solo locale, nessun deploy Aruba.

## 25 ottobre 2026 — Immagine Carta dei Valori, tema 1.6.100 locale

Nuova illustrazione fotografica generata: filari al tramonto e mano che raccoglie uva, comune alla fascia Valori della Home e al fallback della pagina Carta. WebP ottimizzato, sorgente PNG e prompt conservati; precedente asset mantenuto. Overlay e punto focale adeguati ai due contesti, senza cambiare testi o struttura. L’immagine in evidenza della pagina resta prioritaria se impostata nell’editor. Applicazione solo locale, nessun deploy Aruba o modifica al database.

## 25 ottobre 2026 — Documentazione compatta

- Accorpate specifiche e istruzioni in guide di stato; eliminati roadmap completata, assunzioni/decisioni superate e mockup/provini dalla versione corrente. Nessun documento “Attività aperte”; verifiche di lancio nella guida Aruba.
- Conservati Carta V2 e testo privacy come sorgenti distinte dai contenuti correnti. Originali fotografici, manifest e WebP raggruppati in `assets/photography/sito-home/`; rigenerazione senza dipendenze dai mockup.
- Nessuna modifica al frontend del tema, ai dati WordPress o ad Aruba; nessun reimport o commit automatico. Materiale rimosso recuperabile in Git, senza riscrittura della storia.

## 25 ottobre 2026 — Quarto collage

Sei foto scelte dall’utente aggiunte alla galleria Home locale e Aruba: ora 24 scatti distinti/quattro gruppi. Primi tre gruppi invariati, quarto pallino automatico, tema 1.6.99 senza nuovo deploy. Originali conservati.

## 24 ottobre 2026 — Hero approvata, tema 1.6.99

Carosello di gruppi da sei fotografie reali con calice illustrativo naturale, pallini e pausa discreti; nascosto sotto 1024 px, movimento ridotto e controlli da tastiera. Import nella Home locale e aggiornamento nativo di tema/media/sola galleria Aruba, senza import DB locale. Archiviate tutte le 27 immagini originali fornite.

## 22 ottobre 2026 — Anteprima Aruba e core locale

Backup del sito precedente e trasferimento iniziale in `/anteprima/` con DB separato; frontend aperto senza password ma con noindex e protezioni su config/archivi, admin con credenziali cambiate dall’utente. Aruba diventa fonte editoriale. Vecchio sito, DNS/email e PHP globale preservati.

Core locale aggiornato a WordPress 7.1.3 con backup e confronto dati/file, tag Docker allineato. Le copie di build del trasferimento non sono basi per aggiornamenti editoriali successivi.

## Baseline funzionale consolidata

- CPT Eventi/Corsi, backend nativo, calendario strutturato/import TSV, titoli automatici Corsi, stati temporali, scadenze, sold-out/lista d’attesa, quote flessibili, contatti WhatsApp multipli e link Maps. Accesso online Eventi pubblicabile solo esplicitamente.
- Home, archivi/dettagli e pagine associative coerenti; Poppins/Cormorant self-hosted, immagini principali quadrate, focus e responsive, canvas editoriale Eventi/Corsi allineato. Blog su Articoli e gallerie lightbox native.
- Contatti e dati associativi condivisi, Seguici/Newsletter Mailchimp, link brevi, privacy unica, Carta V2 e contenuti associativi in pagine native. Bootstrap demo separato dai dati pubblicati.

## 10 novembre 2026 — Archivio storico dei corsi

- Gestione esplicita delle edizioni concluse senza data finale e del solo anno quando l’inizio non è documentato, con iscrizioni/offerte chiuse e campi storici facoltativi.
- Distinzione fra percorso Sommelier, minicorsi di avvicinamento e corsi tematici. Nessuna migrazione dei corsi esistenti.
- Importate su Aruba 36 edizioni 2020–2026 con testi originali, dati verificati e 17 locandine per 24 schede; corso attivo Falconara 2026 conservato. Copertine ancora mancanti e un annuncio 2020 dubbio registrati separatamente.

- Completato il corso Ancona febbraio 2026 dalla pagina originale: presentazione e 14 lezioni, quote, materiale e tesseramento; due date corrette a marzo su conferma dell’utente e fine al 21 aprile. Relatori storici non documentati mostrati con un trattino.
