# Design system

## Identità e tono

Eleganza calda: molto bianco, spazio, fotografie reali e conviviali, bordeaux misurato e oro FISAR come accento. Identità chiaramente **FISAR Delegazione Castelli di Jesi**; niente “autonoma” nel titolo della hero. Cultura del vino aperta a tutti, non soltanto formazione professionale.

Voce competente, diretta, accogliente, curiosa e informale; evitare burocratese, tecnicismi inutili, toni elitari, commerciali aggressivi o formule artificiose. Riferimento istituzionale: [Carta v0.3.0](sources/carta-dei-valori-v0.3.0.pdf), distinta dalle sintesi editoriali della Home. Non reinterpretare il brand per uniformarlo a un modello grafico generico.

## Colori e logo

| Colore | Ruolo |
|---|---|
| Oro FISAR `#b9aa54` | Marchio, linee e accenti |
| Bordeaux `#3d101d` | Barra di servizio, hero interne, evidenze |
| Crimson `#b33c61` | Accenti selettivi |
| Testo `#282332` | Corpo e titoli |
| Bianco `#ffffff`, tinta calda `#f7f3ef` | Fondi principali e sezioni |
| Giallo `#ffda3d` | Solo offerte Corsi, non sostituisce l’oro del marchio |

Valori CSS e varianti effettive in `theme/fisar-cdj/assets/css/main.css`; modificare i token, non creare una seconda palette per ogni pagina. Contrasto da verificare per il contesto, non garantito dalla sola scelta della tinta.

Loghi ufficiali e originale in `assets/brand/logo/`, guida del brand in `assets/brand/brand-guideline-v1.png`. Header usa il fallback `logo-orizzontale-header.svg`, con FISAR, tricolore e CASTELLI DI JESI allineati; logo personalizzato WordPress prioritario. Non deformare, ruotare, alterare i colori, eliminare il tricolore o rigenerare il marchio con AI. Il logo non è composto con Poppins.

## Tipografia attuale

- **Poppins 400/500/600/700**: corpo, UI, navigazione, hero Home e titoli delle sezioni/card. È anche il font predefinito dei titoli, con peso 500: include messaggi senza contenuti, risultati di ricerca e pagina 404, oltre a Eventi/Corsi/Blog, Carta e pagine associative.
- **Poppins anche per payoff, motto della Carta dei Valori, citazioni e introduzioni editoriali**: il tema e il canvas dell’editor condividono la stessa famiglia. Il preset storico `fisar-heading` resta come alias Poppins per compatibilità con eventuali blocchi salvati.
- WOFF2 self-hosted, subset latino, `font-display: swap`; preload above-the-fold del solo Poppins 400. Nessun font remoto, Inter non usato.

| Contesto | Scala di riferimento desktop |
|---|---|
| Identità Home | Poppins 400, 32–48 px, interlinea 1.1 |
| Sezioni Home/archivi | Poppins 500, 32–40 px |
| Titolo pagina interna | Poppins 500, 32–44 px |
| Card | Poppins 500, circa 20–24 px secondo contesto |
| Corpo interno | Poppins 400, 16–17 px / 1.7; UI almeno 16 px salvo metadati |
| H2/H3/H4 del corpo Eventi/Corsi/Blog | Poppins 500, 24/20/18 px alla scala desktop |
| Grassetti editoriali | Poppins 600 |

Scale fluide, niente riduzione del font per impedire un ritorno a capo. Le eccezioni dimensionali dei componenti vivono nel CSS. Il canvas degli editor Eventi/Corsi/Articoli usa gli stessi font e gerarchia, non i grandi titoli predefiniti di WordPress. La scala condivisa risiede in `editor-content.css`; i titoli di tutti i riquadri principali amministrativi sono 20 px, con interlinea 1,4 e spaziatura verticale di 14 px; le sottosezioni sono 16 px. La regola comune copre Articoli, Corsi ed Eventi, inclusi Visibilità nel sito, Copertina e Categoria del Blog dove presenti, senza dipendere dagli ID dei singoli riquadri.

## Composizione

- Header bianco e top bar bordeaux con gruppo WhatsApp/Instagram/Facebook/Newsletter, senza payoff. Menu a due livelli accessibile; Soci è l’ultima voce, con sfondo caldo chiaro, bordo sottile oro e freccia del disclosure, anche su mobile. Nessuna CTA Diventa socio separata. Il suo sottomenu desktop si allinea al bordo destro.
- Favicon con il solo grappolo del logo FISAR, triangolo grigio e acini oro nei colori originali su fondo chiaro. Sorgente vettoriale in `assets/brand/favicon/`; impostazione nativa WordPress, senza markup aggiuntivo nel tema.
- Home: testo a sinistra, collage/calice a destra da 64rem; nessuna fascia fotografica sotto il testo sui formati stretti. Quattro gruppi attuali da sei foto, cornici avorio, rotazioni leggere, toni non distruttivi. Fotografie reali non ricostruite; calice v2 esplicitamente illustrativo.
- Segue Eventi/Corsi, Blog, Carta dei Valori, Come seguirci e footer. Niente Quattro Porte o fascia di affiliazione sotto la hero.
- Sottotitoli delle intestazioni bordeaux di pagine e archivi: larghezza disponibile del contenitore, senza il precedente limite di 46rem. A capo naturale su schermi stretti; niente `nowrap`, tagli o riduzioni automatiche del font. Descrizioni dei dettagli Eventi/Corsi/Blog conservano la larghezza di lettura precedente.
- Hero interne bordeaux compatte per archivi/pagine associative/privacy/Seguici; Carta dei Valori con immagine illustrativa di vigneto e mano che raccoglie un grappolo, luce calda, overlay e nota locale sotto l’immagine. La stessa immagine è usata nella fascia Valori della Home, non nella sua hero. Sorgente e prompt in `assets/photography/valori-vendemmia-v1.*`; focalizzazione sul 70% orizzontale per conservare il gesto nei ritagli stretti. Non riciclare la foto Home per tutte le intestazioni.
- Date Eventi: intervalli continui con “Dal… al…”, date distinte in elenco con note sotto ogni giornata. Nelle card, due date vicine possono condividere mese/anno; con molte date o appuntamenti già trascorsi si evidenzia la prossima. Periodi attivi marcati In corso. Le etichette compatte si abbreviano e possono andare a capo, senza troncare date.
- Archivio Eventi senza appuntamenti futuri: intestazione Prossimi eventi e una frase informativa subito sotto, senza riquadro o pulsante di contatto. La sezione Eventi conclusi ha 24 px di spazio superiore per rendere subito visibili “Archivio” e il titolo. Con appuntamenti futuri restano titolo, schede e paginazione ordinari.
- Dettagli Eventi/Corsi: locandina contenuta in alto a destra; corpo centrale circa 48rem. Calendario Corso autonomo fino al contenitore largo 76rem, non costretto alla larghezza del testo.
- Eventi con racconti pubblicati: anteprima bordò con testo bianco sotto il titolo, foto di copertina del racconto a sinistra e invito “Rivivi l’evento / leggendo il racconto” a destra. Tutto il riquadro apre l’articolo nella stessa scheda. Con più racconti rimanda all’elenco completo; senza foto resta il solo testo, senza riquadri immagine vuoti.
- Dettaglio Blog: immagine quadrata contenuta a destra del titolo, intera su bianco, non un’immagine enorme sopra il corpo.
- Anteprime Blog e Home senza immagine in evidenza: copertina quadrata `blog-default-cover.svg`, con grappolo vettoriale originale e fondo chiaro. Fallback solo visivo nel template delle card; nessun allegato o immagine in evidenza viene assegnato all’articolo e il dettaglio conserva la propria impaginazione. Una fotografia impostata dall’editor ha sempre precedenza.
- Archivio Blog: da 38rem le schede di ciascuna riga condividono le altezze di titolo, data, estratto e collegamento tramite CSS subgrid. I titoli rimangono completi; su mobile resta il flusso verticale. Il layout Home è indipendente e i browser senza subgrid mantengono il layout flex.
- Blog ed Eventi con 12 elementi per pagina come default, per completare le righe a due e tre colonne. Paginazione condivisa su fondo bianco con bordo bordò, controlli centrati e pulsante bordò “Altri articoli →” / “Altri eventi →”, senza contatore testuale ripetuto. La navigazione interna non eredita il margine superiore del contenitore, mantenendo spaziatura verticale simmetrica; su telefono il collegamento precedente occupa una riga dedicata.
- Filtri discreti sopra la lista Blog e dentro la sola sezione Eventi conclusi: ricerca nel titolo/corpo, anno e mese; nel Blog anche categoria con Tutte le categorie / cinque categorie principali / Altro. Nessun riquadro di sfondo, pulsante Cerca chiaro e selezione Risultati per pagina (12/24/36/48). Azzera filtri e conteggio totale nella riga sotto, allineati a destra. Anno/Mese hanno etichette associate e opzione breve Tutti. Le select restano native, con freccia decorativa interna a 12 px dal bordo e spazio riservato a destra; in modalità colori forzati si ripristina l’aspetto del sistema. Controlli su una riga desktop; ricerca a larghezza piena e anno/mese affiancati su tablet e mobile. Aggiornamento automatico con focus preservato, indicatore testuale nel conteggio e risultati temporaneamente attenuati; form GET funzionante anche senza JavaScript; messaggio specifico per ricerche vuote. I prossimi eventi restano sempre visibili e non filtrati.
- Tutte le gallerie Blog usano automaticamente la **Griglia uniforme**, anche senza stile assegnato al blocco: miniature quadrate, tre colonne da 38rem e due su mobile, spaziatura 8–16 px e ultima riga non dilatata. Foto verticali allineate in alto; ritaglio della sola cornice. Il lightbox nativo mantiene le proporzioni originali grazie alla dimensione proporzionata dell’immagine dentro la cornice.
- Footer unico bianco, distinto dal corpo a tinta calda delle pagine dove previsto. Nessuna seconda fascia bordeaux di footer.

## Componenti da preservare

Locandine Eventi/Corsi quadrate su bianco, immagine intera; immagini Blog quadrate nelle card, ritaglio soltanto visivo. Card con separatore leggero tra titolo e informazioni; pin decorativo anche per Online. Eventi mostrano mese esteso se entra, altrimenti abbreviato, senza cambiare il testo accessibile completo.

Card compatte Home senza abstract Eventi/Corsi; archivi con descrizioni previste. Titoli e link accessibili completi: “Dettagli evento”, “Dettagli corso”, “Leggi l’articolo” con suffisso `.screen-reader-text` del titolo. Titoli non troncati per mantenere artificialmente card uguali.

Corsi: in Home e archivio i futuri precedono quelli già iniziati, con date crescenti dentro i due gruppi. Le etichette sono **In programma** (verde su fondo verde tenue), **Già iniziato** (ambrato su fondo caldo tenue) e **In archivio** (grigio su fondo neutro). Nell’archivio il tag condivide la riga del titolo, anche su telefono: titolo libero di andare a capo, nessuna riga vuota riservata allo stato. In Home resta accanto al livello nel riepilogo superiore. In entrambe le viste è allineato al bordo destro del contenuto della card, anche quando il riepilogo Home va a capo su schermi stretti. Sold-out e offerta restano fasce separate sotto l’immagine, perché descrivono disponibilità e promozione. La fascia gialla **In offerta** include una piccola icona SVG decorativa a etichetta, bordeaux come il testo, in Home, archivio e dettaglio.

Date/orari/luogo leggibili: Accoglienza, Inizio ed eventuale Fine sulla stessa riga quando possibile, wrapping naturale ai forti ingrandimenti. Etichette principali maiuscole coerenti, nome sede distinto dall’indirizzo; ibrido indicato sopra il luogo, Online evidente. Scadenza con “Prenotazioni entro” e data di pari rilievo, nota dentro il box.

Un solo pannello finale di iscrizione/contatto, quote vicine ai canali, scorciatoia nel riepilogo iniziale. Fasce sold-out sotto la locandina, non sopra. Offerta Corsi con cornice e fondo gialli, scadenza facoltativa, senza cambiare prezzi o logiche del plugin.

Carta: testo integrale con sette capitoli e icone decorative oro. Nella Home una sola frase introduttiva, sette titoli numerati da 1 a 7 come nel documento, con le stesse icone e link alle ancore dei capitoli, senza descrizioni; CTA “Leggi la Carta dei Valori completa”. Indice compatto senza separatori o frecce: da 1 a 4 dall’alto verso il basso nella prima colonna, da 5 a 7 nella seconda; colonne indipendenti per non trasferire i ritorni a capo nella spaziatura dell’altra colonna. Su mobile una sola colonna da 1 a 7. Ordine DOM e tastiera invariato, link sottolineati anche senza hover e area cliccabile dell’intera riga. Nota locale informativa con icona info, non allarme. In Delegazione: indice, Consiglio distinto da incarichi non elettivi, Squadra, Statuto e Storia finale; no accordion o nominativi inventati.

Servizi: intestazione bordò compatta, presentazione con fotografia reale affiancata, attività su due colonne e tre passaggi numerati. Racconti su tre colonne con righe condivise tramite subgrid quando disponibile, foto regolari e credito visibile; singola colonna su telefono. Invito finale bordò con pulsante bianco verso il riquadro Responsabile Servizi in Contatti. Dal 9 dicembre 2026 la pagina è collegata dal menu principale come Servizi, dopo Corsi; nessun richiamo Home, componente compatto conservato per la riattivazione.

Percorso sommelier (pagina in revisione): intestazione bordò compatta, introduzione con foto reale di attestati/tastevin, indice ad ancore. Tre livelli con bordo oro, in colonne da 64rem e in sequenza verticale sotto; qualifica finale in evidenza. C&D e percorsi superiori separati, griglia a due colonne da 38rem senza margini automatici tra i gruppi; singola colonna su telefono. Domande e fonti in Dettagli nativi, invito finale bordò verso Corsi/Contatti. Testi sempre leggibili, Poppins e link nella stessa scheda. Durante la revisione accesso dal solo URL, anche su Aruba, senza richiami da altre pagine o menu. Prova grafica sui tre livelli: illustrazioni originali a tratto bordò/oro (calice, territori, abbinamento) collegate da una linea. Disegno progressivo Clayzo di 4,5 secondi alla prima entrata in viewport, poi fermo; pulsante per rivederlo. Fallback SVG completo, movimento ridotto senza animazione.

Soci in Home: fascia con fondo caldo, introduzione e due schede bianche con bordo superiore oro, titoli espliciti e link sottolineati. Due colonne da 38rem, una sui telefoni; link allineati in basso, nessuna altezza fissa. Il sottomenu Soci usa lo stesso disclosure di Chi siamo, con supporto tastiera ed Escape.

Seguici: card bianche, fondo caldo comune e pannello newsletter bordeaux, spaziatura compatta. Stessi componenti e descrizioni della Home, non due versioni da mantenere separatamente.

La ricerca globale usa una lista senza card: tipo di contenuto, data pertinente, titolo, sede e breve estratto; le pagine istituzionali non mostrano una data. Estratto centrato sulla corrispondenza più pertinente (frase completa, parole intere e termini vicini), con contesto e puntini dove il testo è tagliato; evidenziazione tenue dei termini cercati in titolo, luogo ed estratto, senza cambiare il testo originale. Aprendo la ricerca vuota il campo testuale riceve il focus tramite l’attributo HTML nativo `autofocus`, anche senza JavaScript; le pagine con una ricerca già compilata non richiedono focus automatico. A ricerca vuota si mostrano soltanto i controlli e una breve indicazione coerente con il tipo selezionato, senza blocco introduttivo sotto il form. Form compatto con campo testuale, Contenuti (Tutti/Eventi/Blog/Corsi/Pagine) e Cerca; azzeramento e conteggio nella riga inferiore, intestazione bordò compatta come gli archivi. Accesso con lente nell’intestazione sempre disponibile su mobile; etichetta visibile Cerca da 80rem, nome accessibile Cerca nel sito a ogni larghezza. Sotto 38rem logo proporzionato allo spazio restante per mantenere lente e Menu sulla stessa riga, senza alterare il file del marchio.

## Responsive e accessibilità

Mobile-first. Breakpoint del componente, non un’imposizione globale: 38rem per varie griglie, 64rem per hero affiancata; footer quattro colonne solo quando c’è spazio. Testare almeno 320, 390, 768, 1023/1024 e 1440 px, più zoom e testi lunghi. Nessun overflow della pagina: la tabella lezioni può scorrere nel proprio riquadro focusabile.

HTML semantico, un H1 frontend, H2/H3 coerenti, label dei campi, intestazioni di tabella, recapiti testuali oltre ai pulsanti. Focus visibile e navigazione da tastiera di menu, sottomenu e carosello; Escape chiude il sottomenu e restituisce il focus. Non bloccare lo zoom e non affidare contenuti essenziali a colore, icona o hover.

Alt informativi per foto, alt vuoto/`aria-hidden` per decorazioni e icone. Home con ingresso iniziale delle fotografie in successione e cambi successivi una foto alla volta, mantenendo cornici, rotazioni e ritagli approvati. Il calice accompagna soltanto il primo ingresso con la prima oscillazione leggera e un riflesso, per 4,8 secondi, poi resta statico anche durante i cambi delle foto. Il passaggio del mouse sulla sola zona del liquido può riattivare la stessa oscillazione, anche muovendosi al suo interno dopo che il movimento precedente è terminato, senza riavvii mentre è già attiva; vetro e marchio non sono aree interattive. Nessun riempimento o oscillazione amplificata. Carosello con nomi completi, indicatore attivo e pausa; movimento ridotto senza automatismo/dissolvenze, navigazione manuale disponibile. I controlli attuali sono discreti ma conservano aree cliccabili e focus. Non nasconderli soltanto per motivi estetici.

Il sito implementato è il riferimento visivo, non una giustificazione per trasformare un bug in requisito. Se codice, risultato e queste regole divergono, segnalare la discrepanza prima di introdurre una reinterpretazione. Vecchi mockup e screenshot intermedi sono nella storia Git, non specifiche correnti.

- Corsi Sommelier senza immagine in evidenza: fotografia generica `course-default-sommelier.webp` fornita dalla Delegazione, miniatura quadrata nell’elenco e foto intera nel dettaglio. Nessuna assegnazione al database; qualsiasi copertina editoriale ha precedenza. Il fallback non si applica a minicorsi e corsi tematici. Originale e provenienza in `assets/photography/course-default-sommelier.*`.

Come seguirci (Home, tema 1.6.153): icone complete e ferme al caricamento. Quattro accenti brevi su mouse/focus (puntini, riflesso, alone, apertura busta). Riflesso Instagram di 1,6 secondi, con breve permanenza prima di svanire. Nessun ingresso automatico, movimento di testi/card, loop, cambio di destinazioni o modifica alle icone di header/footer. Movimento ridotto lascia le icone statiche; SVG nativo completo senza JS.

Le pagine formative **Diventare sommelier** e **Dopo il diploma da sommelier** condividono intestazione associativa, riquadri `training-*`, CTA e Dettagli delle fonti. La progressione illustrata dei tre livelli compare solo nella prima. Il sottomenu Corsi riusa i disclosure accessibili esistenti. Durante la revisione del 10 dicembre 2026 mostra soltanto programma e archivio; le due pagine formative restano in bozza, come Servizi e Convenzioni. La Home omette automaticamente la scheda Convenzioni mentre la pagina non è pubblica.

Per i testi estesi dei livelli, la variante `training-levels--detailed` mantiene la sequenza verticale anche su desktop, con larghezza massima 56rem e distanza 2rem fra gli elementi. Restano separatori oro, titoli e paragrafi nativi; la progressione illustrata rimane sopra l’elenco. Gli elenchi senza questa variante conservano le tre colonne da 64rem. L’indice comprende anche la sezione `perche-fisar` sui valori e sui riferimenti della Delegazione.

Sottomenu desktop: larghezza intrinseca delle voci (`max-content`), minimo 16rem e massimo 24rem entro il viewport. La voce Dopo il diploma da sommelier rimane su una riga alla dimensione normale; testi più lunghi possono andare a capo. Su mobile resta il layout fluido, senza nowrap.
