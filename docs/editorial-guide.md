# Guida editoriale

## Dove modificare

Lavorare nell’[admin Aruba in produzione](https://www.fisarcastellidijesi.it/wp-admin/) per i contenuti destinati al sito. Dal 10 dicembre 2026 `/anteprima/` reindirizza al sito definitivo e non è più uno staging separato. Il [locale](http://localhost:8090/wp-admin/) è separato: modificare una pagina lì non aggiorna Aruba. Tema e plugin generano parte della presentazione; non tutto quello che si vede è testo della pagina nell’editor.

| Contenuto | Punto di gestione |
|---|---|
| Eventi / Corsi | Menu omonimo, testo a blocchi e metabox dedicati |
| Blog | Articoli WordPress, categorie/tag nativi se utili |
| Home e pagine associative | Pagine; nella Home il tema usa solo i blocchi fotografici riconosciuti |
| Menu | Aspetto → Menu, posizioni principale/footer/social |
| Favicon | Impostazioni → Generali → Icona del sito; usare il PNG da 512 × 512 in `assets/brand/favicon/` |
| Foto e alt | Media; la singola galleria si gestisce invece nella pagina che la contiene |
| Dati associativi condivisi / Mailchimp / destinazioni alias | Configurazione nel plugin, con intervento sul codice |

Titolo della pagina già H1: nel corpo iniziare con H2, H3 per sottosezioni. Eventi, Corsi e Articoli usano nel canvas font e scala del frontend, ma riepiloghi, quote e calendari sono generati dai campi. La **Breve descrizione** nel metabox è il Riassunto nativo; non duplicarla nel testo.

Gli slug nuovi o modificati di Eventi, Corsi, Articoli e Pagine usano lettere ASCII minuscole, numeri e trattini singoli: `pranzo-di-natale-della-delegazione`. Gli accenti vengono traslitterati (`caffè` → `caffe`), emoji e altri simboli eliminati; i titoli conservano invece tutti i caratteri originali. Se non rimangono parole utilizzabili, viene scelto un nome generico del tipo di contenuto. WordPress aggiunge un suffisso numerico in caso di URL già occupato. La regola opera al salvataggio, anche per le bozze: un titolo o testo aggiornato non modifica uno slug già esistente. Per cambiare un URL storico occorre modificare esplicitamente lo slug e verificare il vecchio collegamento; WordPress conserva la cronologia per i contenuti non gerarchici pubblicati. Nessuna riscrittura automatica degli URL esistenti, dei media o delle tassonomie.

## Ricostruzione e importazione dei contenuti storici dai social

Queste regole si applicano alla selezione e al caricamento di eventi, racconti, servizi e altri articoli storici. Le sezioni successive spiegano come gestirli nell’editor.

- **Un solo evento per appuntamento**, riunendo annuncio, promemoria e altri post collegati. Prima controllare che non sia già presente sul sito. Per periodi continuativi e più date distinte seguire le indicazioni del calendario degli Eventi.
- **Testo originale di Facebook**, senza riscriverlo né aggiungere un summary. Togliere dal corpo il titolo ripetuto e spostare le informazioni pratiche nei campi dedicati.
- **Veri elenchi puntati o numerati**: convertire le liste scritte su Facebook con trattini o numeri nei corrispondenti elenchi del sito, mantenendo invariati testo, ordine ed eventuali sottolivelli.
- **Metadati solo quando documentati**: data, accoglienza, inizio, luogo, indirizzo, quote e contatti. Se un’informazione manca, lasciarla vuota; non interpretare una quota assente come gratuità.
- **Copertina dell’evento presa dall’annuncio**, preferendo la locandina quadrata originale del post Facebook o Instagram, oppure il file originale fornito dalla Delegazione. Se non si trova una locandina quadrata corretta nei post, usare la copertina della scheda Evento Facebook, se esiste, anche quando è rettangolare. Verificare titolo, anno, edizione, data e dimensioni effettive del file; non usare una foto del resoconto. Controllare che il file non contenga bordi o spazi vuoti aggiunti. Se nessuna delle due fonti offre una copertina adatta, segnalare l’evento e chiedere l’originale, proseguendo con gli altri contenuti verificati. Seguire la [procedura per le copertine](#copertine-degli-eventi-ricostruiti-dai-social).
- **Resoconti nel Blog**, separati dagli eventi, con testo originale e data di pubblicazione del post Facebook, inclusa l’ora quando disponibile.
- **Anche servizi e altri contenuti associativi possono diventare articoli**, senza un evento collegato. Assegnare la categoria appropriata: Racconti degli eventi, Servizi, Corsi, Vita della Delegazione o Ricordi.
- **Foto alla migliore risoluzione recuperabile**, cercandole anche nel visualizzatore Facebook quando l’esportazione contiene miniature, senza interpolazione. Se il post rimanda a un articolo esterno, cercare lì l’immagine originale e registrarne provenienza e crediti.
- **Gallerie uniformi con ingrandimento**: miniature regolari e immagini intere nel lightbox. Come copertina del racconto usare una foto rappresentativa, generalmente la prima della galleria. Se non si recuperano immagini adatte, usare il fallback con il grappolo previsto per il Blog.
- **Collegamento evento–racconto inserito nell’articolo**: il banner sull’evento compare automaticamente. Sono possibili più racconti dello stesso evento.
- **Link Facebook e Instagram nei metadati del racconto**, con i testi “Guarda il racconto su Facebook” e “Guarda il racconto su Instagram”; niente link social aggiunti nel corpo dell’evento.
- **Selezione editoriale prima del caricamento**: niente duplicati di corsi già presenti; segnalare partecipazioni esterne e casi di organizzazione dubbia. Le esclusioni decise per singoli appuntamenti o annualità non si estendono automaticamente agli altri anni: per esempio, quelle del 2026 non si applicano automaticamente al 2024.
- **Commit e push solo su richiesta**, con messaggi in italiano e prefisso dell’area nel formato `area: descrizione`, come `eventi: aggiorna le copertine originali`. Seguire la [convenzione Git del progetto](../README.md#da-dove-partire).

## Racconti degli eventi nel Blog

In **Articoli → Aggiungi articolo**, il riquadro **Racconto di eventi e corsi** contiene **Evento collegato** e **Corso collegato (facoltativo)**. Scegliere l’evento dall’elenco (titolo e data), quando pertinente. I campi facoltativi **URL del post Facebook** / **URL del post Instagram** sono nel riquadro **Pubblica su Facebook e Instagram**, accanto al pulsante **Prepara post social**: incollare i link ai singoli post disponibili, anche se pubblicati direttamente sui social. I campi restano visibili nell’editor senza aprire la finestra di preparazione. Per un articolo senza un evento o un corso collegato lasciare vuote le relazioni; i link social possono comunque essere compilati.

Il racconto mostra in fondo il rimando all’evento e i collegamenti **Guarda il racconto su Facebook** / **Guarda il racconto su Instagram**. L’evento mostra automaticamente **Leggi il racconto** appena l’articolo è pubblicato; se i racconti sono più di uno, mostra **Leggi i racconti** e l’elenco. Non occorre modificare anche l’evento. Cambiare evento, scollegare un articolo o riportarlo in bozza aggiorna automaticamente i rimandi. Articoli privati, programmati o protetti da password non compaiono nell’evento pubblico.

Per ricostruire i racconti storici usare il testo originale del resoconto Facebook, senza riscriverlo, senza ripetere il titolo nel corpo e senza compilare un summary aggiuntivo. Foto originali nella Libreria media, copertina e Galleria nativa con ingrandimento. I link social appartengono ai metadati, non vanno aggiunti manualmente al corpo. Preparare il primo racconto in bozza per la revisione prima di procedere con gli altri.

Impostare la data di pubblicazione dell’articolo alla data del resoconto originale su Facebook, con l’ora quando disponibile, anziché al giorno del caricamento sul sito. Per il racconto dei vini giapponesi: 12 ottobre 2026, ore 20:39.

L’esportazione Facebook può contenere foto ridotte: prima di caricarle, confrontarne le dimensioni con le versioni disponibili nel visualizzatore Facebook e preferire quelle più grandi, senza interpolazione. Per le gallerie dei racconti conservare le proporzioni originali (ritaglio disattivato) e verificare anche l’immagine ingrandita: il ritaglio delle miniature può essere ripreso dal lightbox nativo. Per il racconto sui vini giapponesi sono state recuperate e sostituite tutte e dieci le foto, fino a 2048 px sul lato lungo, inclusa la copertina.

Negli articoli del Blog tutte le gallerie, nuove e già pubblicate, sono mostrate automaticamente come **Griglia uniforme**: miniature quadrate su tre colonne da 38rem, due sotto questa soglia; anche l’ultima riga mantiene le stesse dimensioni. Il ritaglio è solo della cornice, con priorità alla parte alta delle foto verticali per conservare i volti. Le immagini ingrandite restano intere. Lasciare disattivato il ritaglio nativo; lo stile uniforme gestisce la presentazione senza modificare gli originali. Non occorre modificare o risalvare i singoli articoli. Lo stile resta selezionabile per le gallerie degli altri tipi di contenuto; l’editor mantiene i blocchi e le impostazioni originali. Anche le gallerie storiche shortcode del Blog hanno anteprime quadrate, conservando didascalie e destinazioni dei link.

Le immagini JPEG, PNG, WebP e AVIF caricate da un utente autorizzato ricevono automaticamente copie web leggere durante il caricamento, anche quando il cron dell’anteprima è disabilitato. Il sito usa queste copie responsive per copertine, card e blocchi immagine; gli originali, i collegamenti di ingrandimento e le preparazioni social restano conservati. La conversione non aggiunge ritagli. Se le copie non sono ancora disponibili, compare la versione nativa WordPress.

Per recuperare le immagini precedenti usare **Strumenti → Ottimizzazione immagini → Ottimizza immagini esistenti**. Lasciare la pagina aperta: il lavoro procede a piccoli gruppi, riutilizza le copie già pronte e segnala eventuali errori senza eliminare gli originali. Il pulsante Interrompi termina il gruppo in corso; nella stessa pagina è possibile riprendere. Dopo un aggiornamento della pagina, una nuova scansione ricontrolla anche le immagini già elaborate.

La cache delle pagine pubbliche viene svuotata dopo il salvataggio completo di articoli, eventi, corsi e metadati collegati, comprese quote, orari, visibilità e copertine. Anche Home ed elenchi vengono rigenerati alla visita successiva. Le pagine con parametri e le sessioni autenticate sono escluse. In caso di necessità è disponibile **Impostazioni → WP Super Cache → Contenuti → Cancella la cache**; non occorre usarlo dopo ogni normale modifica.

## Eventi

Compilare data, orari (accoglienza, inizio, eventuale fine), modalità, luogo/indirizzo/città/provincia e, se disponibile, link Maps. Il nome della sede e l’indirizzo sono distinti; non incollare tutto nel solo nome. Per gli ibridi il luogo evidenzia anche la partecipazione online.

Il campo **Nota sugli orari (facoltativa)**, nel gruppo degli orari, permette di aggiungere indicazioni come “Banco d’assaggio aperto dalle 11:00 alle 13:00 circa.” Compare sotto gli orari nel riepilogo, nelle informazioni pratiche e nel messaggio WhatsApp, anche quando gli orari strutturati non sono compilati. Se vuoto non aggiunge una nota; i salvataggi da editor precedenti che non inviano il campo conservano il valore esistente.

Per mostrare gli appuntamenti come elenco puntato, iniziare ogni riga della nota con `- ` oppure `• `. Le righe vuote vengono ignorate; le note normali restano testo. Gli orari strutturati sono facoltativi: lasciarli vuoti quando il programma è già descritto interamente nell’elenco.

Per il grassetto nelle note usare asterischi singoli, per esempio `*Votazioni*: *10:00–12:00*`. Il sito mostra il grassetto senza cambiare colore o dimensione; gli stessi asterischi sono già compatibili con il messaggio WhatsApp. Il campo resta testo semplice e non accetta HTML.

Nel riquadro **Dettagli dell’evento** ci sono la data e la **Breve descrizione (facoltativa)**. Quest’ultima compare nelle liste e sotto il titolo del dettaglio solo se compilata: per gli Eventi non c’è un estratto automatico dal testo. Gli orari effettivi sono sotto il luogo nel riquadro **Modalità, luogo e orari dell’evento**. Il riquadro facoltativo **Ritrovo e spostamenti** segue quello del luogo anche quando WordPress ha già memorizzato un ordine personale dei riquadri; non vengono riscritte le preferenze salvate.

### Copertine degli eventi ricostruiti dai social

**Preferire la locandina quadrata originale del post di annuncio, relativa all’edizione e alla data corrette. Se manca, usare la copertina della scheda Evento Facebook, anche rettangolare.** Le fotografie del resoconto appartengono invece al Blog.

1. Se la Delegazione fornisce il file originale, usare quello. Altrimenti cercare nei post di annuncio e nei promemoria sia su Facebook sia su Instagram, controllando anche tutte le immagini degli album e dei caroselli. Non limitarsi all’esportazione Facebook o alla scheda Evento.
2. Confrontare titolo, anno, edizione, data e dettagli stampati sulla locandina con l’evento. In caso di rinvio o correzione, cercare la versione aggiornata: una locandina quadrata con la vecchia data non è una sostituzione valida.
3. Verificare le dimensioni effettive del file aperto: la miniatura quadrata nella griglia di un social non dimostra che l’originale sia quadrato. Fra le versioni corrette preferire quella quadrata alla copertina orizzontale, poi scegliere la risoluzione maggiore disponibile, idealmente 1080 × 1080 px o superiore.
4. Se non si trova una locandina quadrata corretta nei post, aprire la scheda Evento Facebook e recuperare la sua copertina originale, anche se rettangolare, verificandone data, edizione e dettagli. Se manca anche questa o non è adatta, segnalare l’evento e le fonti controllate e chiedere il file originale alla Delegazione. Non usare una foto del resoconto o una versione con data errata. Proseguire con gli altri eventi verificati.
5. Conservare il file senza interpolazione, ritagli o margini aggiunti per renderlo quadrato. Registrare la provenienza (link al singolo post oppure file fornito dalla Delegazione) e controllare la copertina pubblicata sia nell’elenco sia nel dettaglio dell’evento.
6. Nelle importazioni multiple, verificare ogni abbinamento evento–copertina contro il piano delle fonti approvato, indipendentemente dal file generato dallo script d’importazione. Controllare ID del media, nome del file e immagine effettivamente mostrata sul sito. Copertine identiche assegnate a eventi diversi richiedono una verifica esplicita: la sola corrispondenza fra file d’importazione ed esportazione WordPress non basta.

### Una giornata, un periodo o più date

In **Dettagli dell’evento**, scegliere **Svolgimento**:

- **Una sola giornata**: compilare Data evento, come prima.
- **Periodo continuativo**: compilare Data evento e Data finale (inclusa), per esempio dal 23 al 24 novembre.
- **Più date distinte**: inserire la prima data, poi **Aggiungi data** per le altre giornate. Ogni data può avere una nota pubblica, per esempio “Uscita in giornata con Francesco”. **Rimuovi** elimina la riga; senza JavaScript svuotare data e nota e salvare per ottenere una nuova riga vuota.

Due uscite alternative al FIVI usano date distinte; una permanenza continuativa di due giorni usa un periodo. Appuntamenti con programmi o iscrizioni autonomi possono rimanere eventi separati. Luogo e orari generali valgono per tutte le giornate: le note precisano eventuali differenze. Il calendario viene riordinato cronologicamente, portando con sé le note. Date duplicate, righe con nota ma senza data e periodi invertiti vanno corretti prima di salvare. Il server conserva il calendario precedente se riceve un calendario non valido.

L’evento rimane in programma fino all’ultima giornata, anche negli intervalli fra due appuntamenti. Le card evidenziano la prossima data o il periodo in corso; il dettaglio e WhatsApp elencano tutte le giornate. I filtri anno/mese trovano anche gli eventi che attraversano mesi o anni, senza far coincidere un intervallo vuoto con un evento continuativo. Gli eventi già presenti rimangono di una giornata; nessuna modifica automatica ai loro dati.

### Ritrovo e spostamenti

Se prima dell’attività ci si incontra altrove, compilare il riquadro facoltativo **Ritrovo e spostamenti**: ora, punto di ritrovo, indirizzo, città/provincia, Maps e indicazioni organizzative. Queste ultime sono pubbliche e compaiono nel riepilogo iniziale e nelle informazioni pratiche: usarle per auto condivise, arrivi successivi o coordinate da comunicare separatamente, non per dati riservati agli iscritti.

Si può indicare solo il ritrovo, solo sede/orari dell’evento oppure entrambi. Se è noto solo il ritrovo, lasciare vuoti sede e ora d’inizio effettivi, senza duplicare i dati. Nel dettaglio il blocco Ritrovo è distinto da Orario evento e Luogo evento; le righe vuote non compaiono. Nelle card si dà precedenza al punto di ritrovo con l’etichetta “Ritrovo:”. Gli eventi ordinari restano invariati; negli eventi solo online il ritrovo non viene pubblicato, ma eventuali dati già inseriti restano salvati.

Il link di partecipazione online è nascosto per default. Attivare **Mostra le informazioni per partecipare online** soltanto se deve essere pubblico; altrimenti comunicarlo agli iscritti separatamente, senza inserirlo nel corpo pubblico. Non esiste invio automatico del link.

### Partecipazione e quote

- Selezionare gratuità e necessità di prenotazione separatamente: un evento gratuito può richiederla.
- Quote Soci FISAR/Non soci facoltative. Se la stessa quota si applica anche agli accompagnatori, selezionare **Quota soci FISAR valida anche per gli accompagnatori**: sito e messaggio WhatsApp mostreranno “Soci FISAR e accompagnatori”. La casella riguarda il prezzo; **Chi può partecipare** resta la scelta per l’accesso all’evento. Gli eventi già presenti mantengono le condizioni precedenti finché non viene selezionata esplicitamente. Altre opzioni tramite **Aggiungi quota**: etichetta, importo/testo breve e nota facoltativa. Per quota unica si possono lasciare vuote le prime due e usare una riga personalizzata.
- Un numero come `25` mostra `25 €`; testi come `Da 25 €` o `Offerta libera` restano testi. Per supplementi specificare chiaramente il significato e la valuta, per esempio `+10 €`. Nessuna somma automatica.
- Righe senza etichetta o importo ignorate; `0` valido. Una nota generale chiarisce condizioni comuni. Gratuito nasconde quote e note senza cancellarle.

### Prenotazioni

Inserire recapiti e termine **Tassativo** o **Flessibile**. Il termine tassativo include la data indicata: iscrizioni chiuse dal giorno successivo nel fuso del sito. Quello flessibile lascia i canali disponibili con la nota sulla disponibilità non garantita. Le quote restano leggibili anche a iscrizioni chiuse.

L’editor separa **Contatti WhatsApp**, **Altri canali di contatto**, **Termine delle prenotazioni** e **Altre informazioni sulle prenotazioni**. Data e tipo di termine sono affiancati, con la data per prima in un campo compatto; sui formati stretti vanno a capo mantenendo lo stesso ordine.

Disponibilità: Ordinaria, Sold-out, Sold-out con lista d’attesa. Sold-out semplice nasconde contatti operativi e termine; lista d’attesa usa gli stessi contatti con messaggi dedicati. La scadenza tassativa superata e l’evento concluso impediscono di riproporre un’iscrizione ordinaria. Tornare a Ordinaria non cancella i recapiti. L’avviso posti limitati non conta o prenota posti.

Più contatti WhatsApp con nome facoltativo e numero: accettati `335 1234567` e `+39 335 1234567`; per esteri indicare il prefisso. Nomi e numeri saranno pubblici, anche come testo oltre ai pulsanti. All’apertura compaiono solo i contatti salvati: usare **Aggiungi contatto WhatsApp** per un altro riquadro, anche nei Corsi. Le righe senza numero sono ignorate. Solo senza JavaScript compare una riga vuota da compilare e salvare per aggiungerne una; svuotare il numero per rimuoverla. I recapiti personali non sono il gruppo WhatsApp pubblico.

Nel dettaglio c’è un solo pannello finale **Iscrizione**, raggiungibile dall’alto. Scadenza e nota restano anche nel riepilogo iniziale; non aggiungere manualmente un secondo pannello nel testo. Un Evento può essere collegato a un Corso dal riquadro **Corso collegato**, nel pannello principale dei metadati dell’editor, prima di **Messaggio WhatsApp**.

### Eventi, Corsi e articoli non elencati, accessibili tramite link

Nel pannello principale dei metadati dell’editor, aprire **Visibilità nel sito**, in cima agli altri riquadri, e selezionare **Non elencato — accessibile tramite link**. Il contenuto deve essere **pubblicato** per aprirsi senza account WordPress: il flag non rende pubblica una bozza. Condividere il normale URL, non il link di anteprima riservato agli utenti WordPress. La descrizione del controllo si adatta a evento, corso o articolo.

Il contenuto resta escluso da Home, archivi e relativi filtri/conteggi, ricerca, feed, sitemap e raccolte REST pubbliche. Un articolo non elencato non compare nei racconti automatici di Eventi e Corsi, né nei collegamenti Articolo precedente/successivo. Un Corso non elencato non viene richiamato dagli Eventi o dagli articoli collegati; allo stesso modo il rimando a un Evento non elencato viene nascosto nel Blog. Le associazioni salvate restano intatte e disponibili nell’editor. Il dettaglio diretto mantiene le proprie informazioni e i racconti normalmente elencati. La pagina richiede `noindex`. Gli amministratori continuano a trovare i contenuti nell’editor e negli elenchi, identificati da **Non elencato**.

Il link può essere inoltrato e non costituisce una protezione con password. Per elencare normalmente il contenuto, togliere la spunta e salvare: URL, testo e associazioni rimangono gli stessi. Il flag è disattivato per default e non viene cambiato da un vecchio editor o da un salvataggio che omette il nuovo riquadro. Il campo preesistente degli Eventi viene mantenuto, senza migrare o modificare le scelte già salvate.

### Cancellazioni e rimborsi

Il riquadro **Cancellazioni e rimborsi** si trova nel pannello principale dell’Evento, subito dopo **Iscrizioni**, anche con un ordine personale già salvato. Le condizioni riguardano il rimborso della quota in caso di rinuncia del partecipante.

- **Non specificata** è la modalità iniziale: nessuna condizione viene presunta o mostrata. Non cambia gli Eventi precedenti.
- **Regole per scadenza** permette di inserire fino a 20 termini con data, ora facoltativa e percentuale di rimborso tra 0 e 100 (anche decimale). Le righe vuote vengono ignorate e le scadenze mostrate in ordine cronologico. I termini sono inclusivi; senza ora comprendono l’intera data, senza stampare un orario inventato. Gli orari seguono il fuso del sito.
- **Dopo l’ultima scadenza** va scelto esplicitamente: rimborso da verificare con la Delegazione, nessun rimborso oppure una percentuale specifica. Non significa pagare un costo aggiuntivo per cancellarsi. Le **Note facoltative** possono spiegare come comunicare la rinuncia o altre condizioni.
- **Solo testo** consente condizioni con formattazione libera, senza aggiungere le regole strutturate. Tornando a Non specificata non viene mostrato nulla.

Per la formula abituale, inserire una sola scadenza con rimborso **100%**, lasciare vuota l’ora se non è stata stabilita e scegliere **Rimborso da verificare con la Delegazione** per il periodo successivo. Le condizioni compaiono nella sezione pubblica Iscrizioni/Partecipazione, anche dopo la chiusura delle prenotazioni e negli Eventi conclusi; vengono incluse anche nel messaggio WhatsApp generato dai dati salvati. Le date vengono conservate, senza reinterpretarle in base a oggi. Il testo pubblico e WhatsApp usa **rimborso completo** per il 100%, **nessun rimborso** per lo 0% e la percentuale negli altri casi, anche per la condizione finale. Con una sola scadenza si legge **Dopo questa data**, oppure **Dopo questo termine** se è indicata anche l’ora; con più scadenze resta **Dopo l’ultima scadenza**. Nell’editor i valori restano numerici.

L’editor segnala e blocca righe incomplete, percentuali fuori intervallo, scadenze duplicate o una condizione finale mancante. La validazione lato server conserva le condizioni precedenti in caso di dati malformati e mostra un avviso nel riquadro. Un editor precedente o un salvataggio che omette il pannello non cancella le condizioni già salvate. Non copiare di nuovo la policy nella descrizione o nelle informazioni aggiuntive delle prenotazioni.

### Messaggio da incollare in WhatsApp

Nel riquadro autonomo **Messaggio WhatsApp**, in fondo ai campi dell’evento, usare **Genera messaggio WhatsApp**. La generazione legge la versione salvata: con modifiche non salvate, evento nuovo o salvataggio in corso la finestra mostra un avviso e non genera/copia dati precedenti. Chiudere, salvare l’evento e riaprire; non occorre ricaricare la pagina dopo un salvataggio riuscito. Sono controllati titolo/testo WordPress e campi aggiuntivi, inclusi contatti, quote e note. Non salva, pubblica o invia nulla.

La finestra presenta il testo modificabile e un’anteprima della formattazione. **Copia messaggio** copia il testo con `*grassetto*` e `_corsivo_`, non HTML o Markdown con doppi asterischi. Le intestazioni del corpo (blocchi Titolo, da H1 a H6) diventano MAIUSCOLE e in grassetto, con 🔹 iniziale quando non hanno già un’emoji o un simbolo; per esempio `*🔹 IN DEGUSTAZIONE*`. Gli URL nei titoli conservano maiuscole e minuscole originali. I normali paragrafi, anche in grassetto, non vengono trasformati in intestazioni. Se il browser nega la copia, seleziona il testo per la copia manuale. Per generare nuovamente chiudere e riaprire la finestra: le modifiche fatte solo nell’anteprima vengono sostituite. Chiudendola, il contenuto dell’evento resta invariato.

Ordine standard: titolo in MAIUSCOLO → descrizione → data/ritrovo/luogo/orari → partecipazione → quote → scadenza/disponibilità → contatti → note → “🌐 TROVI I DETTAGLI ANCHE SUL SITO” con link alla pagina, solo se pubblicata senza password. Al titolo viene aggiunto 🍷 soltanto se non contiene già un’emoji o un simbolo, anche quando si trova alla fine; maiuscolo e grassetto restano applicati. I titoli di sezione del corpo, anche in paragrafi in grassetto con emoji, precedono la riga successiva senza riga vuota. Gli avvisi su bozze, data mancante e messaggi lunghi sono fuori dal testo da copiare.

Il messaggio ignora le date trascorse: anche un evento passato o con termine tassativo già superato mantiene dati, scadenza e contatti per prenotare. Restano invece rispettati gratuità, sold-out/lista d’attesa scelti nell’editor e la visibilità dell’accesso online. È una regola del solo generatore: il sito continua a chiudere le iscrizioni e a nascondere i link online quando previsto. Controllare le date prima di condividere un evento vecchio.

Scadenza nel formato **PRENOTAZIONI ENTRO DOMENICA 4 OTTOBRE**, tutto maiuscolo e senza anno; la data dell’evento resta completa. Per la lista d’attesa: **SOLD-OUT - LISTA D’ATTESA** e scadenza con suffisso **(LISTA DI ATTESA)**. I contatti sono sempre introdotti da **INFO E PRENOTAZIONI**, anche con lista d’attesa.

Presentazione, vini in degustazione, menu e altri dettagli editoriali vengono dal testo dell’evento: titoli, paragrafi, grassetti, corsivi, elenchi e link sono convertiti, senza inventare o riassumere contenuti. Immagini/gallerie non sono copiate: allegare separatamente la locandina. Non vengono eseguiti shortcode o contenuti incorporati. Il numero esatto di posti non è un campo strutturato: se necessario, indicarlo nella descrizione o correggere l’anteprima. Controllare eventuali ripetizioni se informazioni pratiche già compilate nei campi sono state scritte anche nel corpo.

## Corsi

Compilare tipo di corso (Percorso Sommelier, Minicorso di avvicinamento al vino o Corso tematico), eventuale livello, città e provincia, sede/indirizzo/Maps, Direttore e date documentate. Il corso è attivo in base alla data di fine, non alla possibilità di iscriversi: può essere in svolgimento e avere iscrizioni chiuse. Senza data fine non risulta attivo.

Per una scheda storica, selezionare **Corso in archivio**, anche se la data finale è sconosciuta: compare nei Corsi passati e non accetta iscrizioni né mostra offerte. Lo stato pubblico **In archivio**, usato nelle card e nel dettaglio, non certifica lo svolgimento o il completamento del corso. Le date mancanti rimangono vuote. Se non si conosce l’inizio esatto, compilare **Anno dell’edizione** con il solo anno documentato: card e dettaglio mostrano “Edizione 2023”, senza inventare giorno o mese. Una data di inizio conosciuta ha precedenza sull’anno. L’archivio è ordinato per inizio, oppure anno quando l’inizio manca; in assenza di entrambi usa la fine o la data editoriale. Non selezionare Corso in archivio per corsi ancora in svolgimento. Minicorsi e corsi tematici usano titolo personalizzato e livello vuoto se non previsto.

**Corso annullato**, nel riquadro Durata del corso, conserva scheda e dati e disattiva iscrizioni e offerte anche con date future. Il corso pubblicato compare nei Corsi passati, nelle ricerche e nei filtri con la stessa dicitura **In archivio** degli altri corsi storici; nessuna etichetta di annullamento viene aggiunta sul frontend. Nell’elenco amministrativo compare “Corso annullato”. Togliendo la spunta si ripristina il comportamento secondo date e stato archivio. Non vengono modificati automaticamente lo stato di pubblicazione WordPress o gli URL. La spunta va usata solo nei casi documentati: non occorre classificare retroattivamente corsi dallo svolgimento incerto. Il corso di Ancona previsto dal 17 febbraio 2026 è contrassegnato come annullato.

L’editor distingue **Percorso e direzione** da **Durata del corso**: inizio e fine sono campi compatti affiancati, separati dal termine delle iscrizioni. Recapiti, termine e informazioni aggiuntive hanno sottosezioni distinte, come negli Eventi.

**Titolo Automatico** compone “Corso Sommelier [livello] – [città (provincia)]” e lo aggiorna al salvataggio. **Personalizzato** mantiene il testo libero. La città va compilata nel campo, non viene letta dal titolo; lo slug esistente non cambia automaticamente. Nell’archivio la data visibile è quella di inizio; la sede sostituisce la sola città quando disponibile.

Il pannello finale è **Informazioni e iscrizioni**: invito a contattare la Delegazione, non iscrizione automatica. Disponibilità, scadenze e WhatsApp multipli funzionano come per gli Eventi, ma senza il flag “Iscrizione richiesta”. Non ci sono quote Soci/Non soci imposte né modalità online/ibrida dei Corsi.

Separare **Quota di partecipazione**, **Cosa comprende il corso** e **Tesseramento FISAR**, in questo ordine nell’editor e nel dettaglio. Nell’editor segue **Offerta promozionale**, con data compatta facoltativa. I testi liberi possono spiegare rate, condizioni e dotazioni. Un numero isolato riceve `€`; non servono duplicazioni del riepilogo pratico nel corpo.

**Corso in offerta** rende visibile la fascia gialla. Fine offerta facoltativa e inclusiva; senza data va disattivata manualmente. Sold-out, lista, chiusura o corso concluso nascondono il banner. Prezzi e termine iscrizioni sono indipendenti: il flag non li modifica.

### Calendario lezioni

Si può compilare direttamente **Lezioni del corso**; la sezione **Importa da un foglio di calcolo** è un’alternativa facoltativa.

1. Da Excel/Sheets copiare celle tabulate: **Numero lezione, Data, Orario, Titolo, Relatore, Note**.
2. Incollare nel campo di importazione e controllare l’anteprima; poi salvare il Corso.
3. Il numero è manuale/facoltativo (`03`, `3 bis`), non rinumerato dal sito. L’ordine segue data e orario.
4. Date accettate: `GG/MM/AAAA`, `GG-MM-AAAA`, `GG.MM.AAAA`, `AAAA-MM-GG`. Anche il precedente formato senza numero è supportato.

Data e titolo sono necessari; non incollare una tabella HTML. Dopo import riuscito il testo sorgente si svuota, così le correzioni alle righe non vengono sovrascritte al salvataggio. Righe senza numero mostrano `—`; il giorno della settimana è automatico. La colonna Note pubblica compare solo se almeno una nota è presente. Se un relatore storico non è documentato, lasciare vuoto il campo: nei corsi conclusi compare `—`; nei corsi attivi resta “Da definire”. L’avviso sulle possibili variazioni resta sotto la tabella. Eventi collegati compaiono automaticamente nella pagina Corso.

## Blog e fotografie

### Racconti collegati ai corsi

Nel riquadro **Racconto di eventi e corsi** dell’articolo, scegliere **Corso collegato (facoltativo)** dal menu a selezione singola. Le voci mostrano mese/anno di inizio e titolo, ordinate dall’edizione più recente alla più vecchia; per i corsi storici con il solo anno viene indicato quello, mentre le edizioni senza data sono in fondo. “Nessun corso” rimuove il collegamento. I vecchi articoli collegati a più corsi restano leggibili; un avviso nell’editor segnala che al successivo salvataggio sarà mantenuto soltanto il corso selezionato. Il collegamento si inserisce soltanto nell’articolo: banner ed elenco nella pagina del corso e rimando dal racconto sono automatici. I racconti del corso seguono la data di pubblicazione, dal più vecchio al più recente; si possono inserire durante il corso o dopo la conclusione. Senza racconti non compaiono sezioni vuote. Bozze, articoli privati, programmati o protetti da password sono esclusi dai rimandi pubblici, così come i corsi non pubblici.

Collegare l’edizione documentata da sede, livello e date, non semplicemente il corso più vicino nel tempo. Un racconto pubblicato nell’anno successivo può appartenere a un corso iniziato l’anno precedente, soprattutto per esami, consegne e recuperi del periodo pandemico. Non collegare una notizia sul terzo livello alla scheda del primo livello solo perché la città coincide. Nei post collettivi confermare le classi partecipanti prima di selezionarle tutte. Conservare testo, data, copertina, gallerie, categoria e metadati social dell’articolo; la relazione con un Evento può coesistere con quelle ai Corsi.

Il Blog raccoglie racconti, approfondimenti e annunci negli **Articoli**, mantenendo `/news/`. Categorie e tag sono quelli nativi, senza una tassonomia custom obbligatoria.

I filtri pubblici usano le categorie **Racconti degli eventi**, **Servizi**, **Corsi**, **Vita della Delegazione**, **Ricordi**. Si assegnano da **Categoria del Blog**, nel riquadro principale **Descrizione e immagini dell’articolo**, oppure dalla modifica di gruppo. **Altro** è un filtro automatico, non una categoria da assegnare: mostra gli articoli fuori da tutte le categorie principali, inclusi quelli ancora da classificare. **Tutte le categorie** mostra invece l’intero archivio. Le categorie principali sono riconosciute tramite gli slug documentati nell’architettura; nuove categorie non principali confluiscono in Altro.

Anno/mese nel Blog riguardano la data di pubblicazione, negli Eventi la data dell’evento. La ricerca controlla titolo e corpo; i filtri possono combinarsi, si applicano all’intero elenco e rimangono nei collegamenti alle altre pagine. Negli Eventi il form agisce soltanto sugli **Eventi conclusi**, lasciando sempre visibili i prossimi appuntamenti. Un cambio di filtri riparte dalla prima pagina, **Azzera filtri** torna all’elenco completo conservando il numero di elementi per pagina; negli Eventi entrambi riportano direttamente alla sezione dei conclusi. Il numero totale dei risultati compare sempre sotto i controlli, a destra accanto ad Azzera filtri. **Risultati per pagina** offre 12, 24, 36 e 48 e rimane nell’URL condivisibile. Le selezioni aggiornano subito l’elenco; il testo dopo una breve pausa (650 ms), mantenendo il cursore nel campo. **Cerca** e Invio restano disponibili. Con JavaScript anche **Azzera filtri**, la paginazione e i tentativi dopo un errore aggiornano soltanto l’elenco, senza ricaricare la pagina. Il reset mantiene la posizione e riporta il focus alla ricerca; cambiando pagina la vista passa ai nuovi risultati. L’URL può cambiare senza provocare ricaricamenti e usa nomi semplici: `search`, `anno`, `mese`, `categoria`, `per_pagina`. Anche i precedenti URL con prefisso `fisar_` continuano a funzionare. Senza JavaScript rimane la navigazione GET ordinaria. Le opzioni brevi **Tutti** sono identificate dalle etichette accessibili Anno/Mese.

Nel riquadro **Descrizione e immagini dell’articolo** si trova la **Breve descrizione (facoltativa)**: compare nelle liste e sotto il titolo del dettaglio. Se vuota, le liste ricavano un estratto dal testo, mentre sotto il titolo non compare. È un unico campo nativo, non una copia del Riassunto. Nello stesso riquadro si trovano **Categoria del Blog** e **Immagine principale**, con i controlli nativi per scegliere, sostituire e rimuovere la copertina; non occorre aprire la barra laterale. La galleria nel testo resta distinta dalla copertina. Negli Eventi e nei Corsi la copertina si gestisce dal riquadro **Copertina** del pannello principale. Le immagini e le categorie già assegnate vengono conservate.

Per le immagini principali di Eventi, Corsi e Blog usare preferibilmente **1080 × 1080 px**. Le locandine di Eventi/Corsi rimangono intere su bianco; le foto Blog non quadrate possono essere ritagliate nelle card, ma sono intere nel dettaglio. Evitare testi essenziali ai bordi.

Nel corpo degli Articoli inserire blocchi Galleria nativi. Le nuove gallerie hanno l’ingrandimento al clic predefinito; si disattiva con Collegamento → Nessuno. Gallerie già esistenti/copiate e immagini singole mantengono le impostazioni proprie. Aggiungere alt informativi; un’immagine decorativa può avere alt vuoto.

## Anteprime dei link condivisi

Le anteprime di Home, pagine, Eventi, Corsi e Articoli sono automatiche: titolo corrente, copertina in evidenza e breve descrizione nativa, se compilata; altrimenti fino a 200 caratteri dal testo, senza modificare il corpo o salvare un riassunto. Non occorre compilare nuovi campi o risalvare le schede già pubblicate. Cambiare titolo, testo o copertina aggiorna i metadati alla successiva richiesta. WhatsApp e Facebook possono conservare in cache un’anteprima già acquisita.

La copertina viene proposta intera nella variante grande di WordPress, senza un nuovo ritaglio; il formato finale della card dipende dall’app. Se manca una copertina raster utilizzabile, interviene l’immagine istituzionale PNG con logo FISAR. Home e archivi usano l’immagine istituzionale. Non viene cercata automaticamente una fotografia dentro le gallerie. Gli archivi filtrati condividono i metadati dell’archivio generale.

I metadati non includono gallerie, file incorporati, shortcode, blocchi dinamici o campi pratici riservati. Bozze, anteprime e contenuti privati, programmati o protetti da password sono esclusi. Il noindex dell’ambiente di anteprima resta indipendente e non viene disattivato. Nessun plugin social esterno richiesto.

## Home e carosello

La Home mostra sezioni generate: Hero → Eventi/Corsi → Blog → Essere soci FISAR → Carta dei Valori → Come seguirci → footer. Copy della hero, limiti e indice Valori sono nel tema, non nel normale corpo della pagina. La fascia Valori presenta una frase introduttiva e sette titoli numerati da 1 a 7, senza descrizioni: ogni titolo porta al capitolo corrispondente della Carta tramite la sua ancora. Il pulsante apre il documento completo. Le Quattro Porte e la fascia istituzionale sotto la hero non ci sono.

Per la galleria: Pagine → Home “FISAR Castelli di Jesi” → Modifica → Riepilogo del documento → **Galleria**. È la Galleria top-level con classe `hero-collage`, senza link/didascalie. Non è un album separato in Media.

- Foto singole in ordine fisso, non casuale: 1–6 primo collage, 7–12 secondo, ecc. Ogni sei foto un altro gruppo/pallino; attualmente 24 foto/quattro gruppi. Preferire gruppi completi e scatti distinti.
- Le prime due di ciascun gruppo occupano i riquadri grandi, le altre quattro i dettagli. Controllare i ritagli, soprattutto con volti e foto verticali; il calice può coprire una parte del primo dettaglio.
- Le classi Immagine `hero-focus-X-Y` indicano il punto focale percentuale. Conservarle o aggiornarle con chi cura il layout quando si sostituisce uno scatto; non sono un filtro applicato all’originale.
- Il calice è un blocco Immagine top-level separato, classe `hero-glass`: lasciarlo fuori dalla Galleria. È illustrativo, non una fotografia di un oggetto reale.
- Album, calice e controlli spariscono sotto 1024 px; testo e CTA restano. Niente opzioni di test nel frontend.

L’[archivio fotografico](../assets/photography/sito-home/README.md) conserva tutti i 27 originali, selezione e derivati. Non caricare automaticamente ogni originale nella Libreria media: pubblicare solo ciò che serve, ottimizzato. Il manifest del repository documenta la selezione applicata, non si sincronizza da solo con una galleria modificata su Aruba.

## Pagine associative, menu e contatti

Menu principale: Chi siamo, Eventi, Corsi, Blog, Seguici, Contatti, **Soci**. Soci è l’ultima voce, evidenziata su desktop e mobile con sfondo chiaro e bordo oro tramite la classe nativa `menu-item--members`; nessun pulsante Diventa socio separato. Chi siamo contiene La FISAR, La nostra delegazione, Consiglio e incarichi, Carta dei Valori e Statuto. Soci contiene **Vantaggi e iscrizione**. Corsi contiene **Corsi in programma** (`/corsi/#active-courses`) e **Corsi passati** (`/corsi/#past-courses`), in questo ordine. Menu gestiti nativamente da Aspetto → Menu; conservare URL e ancore anche cambiando titoli visibili.

Dal 10 dicembre 2026 **Diventare sommelier** (3926), **Dopo il diploma da sommelier** (4127), **Servizi sommelier** (3909) e **Convenzioni per i soci** (4116) sono in **bozza** su Aruba, in attesa di revisione. Conservare testi, fotografie, slug e riferimenti per il lavoro editoriale; non ripubblicarle né reinserirle nei menu o nei richiami pubblici senza richiesta dell’utente. Le bozze non compaiono nella ricerca interna e non sono accessibili anonimamente dagli URL precedenti; usare Pagine → Modifica/Anteprima con accesso amministrativo per la revisione.

| Pagina | URL / contratto da conservare |
|---|---|
| La FISAR | `/la-fisar/`; testo nazionale distinto dalla delegazione locale |
| La nostra delegazione | `/la-nostra-delegazione/`; classi `delegation-*`, sezioni `valori`, `consiglio`, `incarichi`, `squadra`, `statuto`, `storia` |
| Carta dei Valori | `/carta-dei-valori/`; primo Paragrafo `values-scope-note` per la nota locale, payoff `lead` nel corpo |
| Vantaggi e iscrizione | `/unisciti-a-noi/`; pagina unica per vantaggi, quote, adesione e rinnovo; informazioni da ricontrollare ai rinnovi |
| Convenzioni per i soci | `/convenzioni/`; elenco nazionale dei locali associati distinto dagli accordi locali della Delegazione |
| Seguici | `/seguici/`; canali/modulo condivisi con Home, ancora `newsletter-page` |
| Servizi sommelier | `/servizi/`; pagina nativa a blocchi, contatto tramite `/contatti/#servizi` |
| Diventare sommelier | `/diventare-sommelier/`; tre livelli, esame e FAQ iniziali; conserva URL, immagine e animazione, con rimando alla pagina successiva |
| Dopo il diploma da sommelier | `/dopo-il-diploma-da-sommelier/`; C&D e percorsi superiori, riferimenti nazionali, Contatti ed Eventi; rimando al percorso di base |
| Contatti | `/contatti/`; introduzione editoriale, dati comuni generati dal plugin, ancora `servizi` per il Responsabile Servizi |
| Privacy | Pagina scelta nelle impostazioni Privacy; conservare `navigazione-e-cookie` |

La sezione Home **Essere soci FISAR** mostra attualmente la sola scheda **Vantaggi e iscrizione**. La scheda Convenzioni resta predisposta e non viene renderizzata mentre la pagina è in bozza. Il componente mostra solo destinazioni pubbliche senza password; i testi brevi delle schede sono nel componente del tema `template-parts/home-members.php`. Le pagine restano modificabili da Pagine. In Convenzioni conservare il link all’elenco nazionale `https://www.fisar.org/locali-associati/`; pubblicare nomi, sconti e condizioni locali solo dopo conferma. In attesa dei dettagli, la sezione locale invita a contattare la Delegazione.

Nella Delegazione la storia è ultima, per distinguere i fondatori dal direttivo attuale; nota introduttiva sul 2010. Il documento storico del 2010 non è lo statuto vigente. Nel riquadro Statuto usare `/statuto/`, alias al documento Drive fornito: non è un download diretto. Incarichi non elettivi distinti dal Consiglio; Eventi dopo Organizzazione Corsi e Didattica.

Le icone della Carta sono aggiunte dal tema in base alle ancore H2: `chi-siamo`, `persone-e-modo-di-lavorare`, `curiosita-e-apertura`, `vino-con-consapevolezza`, `semplicita-e-informalita`, `inclusione-e-accoglienza`, `ognuno-puo-contribuire`. Non rinominarle insieme ai titoli. La Carta è locale e non rappresenta necessariamente i principi della FISAR nazionale; il PDF v0.3.0 di riferimento, compresi i grassetti, è nelle [sorgenti](sources/README.md); la trascrizione V2 è conservata come versione storica.

Footer unico bianco. Dati/recapiti ufficiali, SDI e RUNTS provengono da `fisar_cdj_get_delegation_details()` nel plugin; non duplicarli nei testi di Contatti. Le due mail sono alternative equivalenti; il telefono del Delegato non è automaticamente un contatto WhatsApp. La sede associativa non è necessariamente la sede delle attività.

La pagina **Servizi sommelier** si modifica da Pagine: presentazione con foto, attività (incluse feste, sagre ed eventi aziendali), tre passaggi organizzativi, racconti e invito al contatto. Conservare le classi dei gruppi `services-*` e dei pulsanti `services-button` per il layout. I tre racconti di Staffolo, Slow Wine Fair e Merano sono una selezione manuale di blocchi nativi, non un elenco automatico; mantenere fonti e crediti delle immagini, incluso Michele Purin per Slow Wine Fair. Il collegamento al Blog filtrato per Servizi apre gli altri articoli. Non aggiungere prezzi, disponibilità o dotazioni non concordati.

I pulsanti Servizi rimandano a `/contatti/#servizi`: nome ed email del responsabile sono centralizzati nelle chiavi `services_name` e `services_email` della configurazione comune del plugin. Non copiarli nel corpo della pagina Servizi. La pagina Servizi è in bozza e senza collegamenti pubblici nel menu, nel footer o nella Home. Il componente Home è conservato ma non incluso nel template; quando sarà riattivato usa la copertina della pagina pubblica senza password. Il riquadro del responsabile in Contatti resta disponibile e non contiene link alla pagina Servizi.

Le informazioni formative sono divise fra due Pagine native, entrambe in bozza durante la revisione. **Diventare sommelier** (3926) conserva i tre livelli, l’esame, la fotografia, l’animazione e le FAQ per iniziare. L’ancora storica `dopo-il-diploma` resta come rimando alla nuova **Dopo il diploma da sommelier** (4127), che raccoglie C&D, Relatore, Degustatore ufficiale, Direttore di corso e tecnica di servizio. Il C&D è successivo alla qualifica: non è un quarto livello né conferisce automaticamente le ulteriori qualifiche. Conservare la distinzione fra formazione base delle Delegazioni e sessioni superiori nazionali; requisiti, date e costi vanno verificati sulle singole edizioni e sulle fonti correnti. Le [fonti e revisioni](sources/percorso-sommelier-fonti.md) e i due riferimenti HTML documentano i testi, senza sincronizzazione automatica con Aruba. Gruppi `training-*`, livelli in elenco ordinato, FAQ e fonti in Dettagli nativi; testi modificabili da Pagine. La FISAR rimanda temporaneamente al programma nazionale `https://www.fisar.org/formazione/base/i-corsi/`. Vantaggi e iscrizione rimanda ai locali associati nazionali `https://www.fisar.org/locali-associati/`; non collega la bozza Convenzioni. Nessun richiamo alle quattro bozze dalla Home o dalle altre pagine pubbliche. Calendari, quote, materiali e iscrizioni restano nelle singole schede; per orientamento e prosecuzione si rimanda alla Delegazione.

Le introduzioni sotto il titolo delle Pagine provengono dal **Riassunto** nativo, ora modificabile nel pannello Pagina → Modifica riassunto. Non occorre inserirle anche nel corpo. Il 9 dicembre 2026 la frase di Seguici è stata aggiornata a «Scegli il canale che preferisci per ricevere aggiornamenti su eventi, corsi e vita della Delegazione.».

Nella pagina Diventare sommelier, i tre livelli hanno descrizioni estese in sequenza verticale: conservare nell’elenco ordinato entrambe le classi `training-levels training-levels--detailed`. L’introduzione comprende professionisti e appassionati; evitare motti generici e spiegare gli argomenti concreti. La sezione `perche-fisar` collega Carta dei Valori e riferimenti Slow Food/Slow Wine, distinguendo le scelte della Delegazione dalla formazione nazionale. Indice, FAQ, esame e rimando dopo il diploma restano blocchi nativi modificabili.

Menu social comune per barra/footer/card. Destinazioni brevi: `/whatsapp/` (gruppo, non canale), `/facebook/`, `/instagram/`, `/newsletter/`. Aggiornare destinazioni/configurazione nel plugin e non creare pagine che occupino questi alias. Il modulo newsletter è condiviso: modificare le descrizioni nei componenti comuni, non in copie separate dei template.

## Newsletter e privacy

Nome, cognome ed email inviati direttamente a Mailchimp, non archiviati in WordPress. Consenso obbligatorio e link all’informativa; conferma email, tracking e messaggi dipendono dall’Audience Mailchimp. Non dedurre che siano configurati dal solo funzionamento del modulo.

Nessun analytics o pixel custom previsto nel progetto; informativa unica, Cookie Policy precedente in bozza e alias verso la sezione privacy. I testi legali pubblicati si modificano su Aruba; la copia nelle sorgenti è storica e non certifica la configurazione futura. Le verifiche prima del lancio sono nella [guida di pubblicazione](deployment-aruba.md), non in un documento separato di attività.

Nell’archivio pubblico Corsi la ricerca comprende titolo, testo, città, sede e indirizzo. Anno, tipologia e città si possono combinare; l’anno segue l’inizio documentato oppure l’anno dell’edizione se manca una data precisa. Il mese non viene proposto. I menu anno/città comprendono solo i corsi conclusi pubblicati; mantenere città e sede nei rispettivi campi per consentire il ritrovamento. I filtri non modificano i corsi attivi.

Per i corsi Sommelier senza una locandina documentata il tema mostra automaticamente la fotografia generica fornita dalla Delegazione; non viene presentata come foto di quella specifica edizione. I minicorsi di avvicinamento al vino senza copertina usano invece la fotografia rappresentativa di una lezione con docente e partecipanti, scelta dal sito ufficiale FISAR. Originale, fonte e lavorazione sono conservati in `assets/photography/course-default-introductory.*`: non viene attribuita alle specifiche edizioni storiche. Le card mostrano un ritaglio quadrato, mentre il dettaglio conserva la foto intera. Lasciare vuota l’immagine in evidenza finché non si trova l’originale: assegnandola, questa sostituirà automaticamente il fallback nell’elenco e nel dettaglio. I corsi tematici mantengono le proprie immagini o l’assenza di copertina.


### Ingrandimento delle gallerie su telefono

Le gallerie di Blog, Eventi, Corsi e Pagine usano PhotoSwipe: tocca una foto, poi allarga due dita per ingrandirla e trascina per esplorare i dettagli. Puoi cambiare foto con le frecce o con uno scorrimento quando la foto è ridotta. Chiudi con ×, oppure Escape da tastiera.

L’editor rimane quello WordPress: abilitare l’ingrandimento al clic o il collegamento al file media per le immagini desiderate. I link personalizzati e l’ingrandimento disattivato vengono rispettati. Anche le vecchie gallerie shortcode con link al file sono supportate. Le foto di gallerie diverse non vengono unite; nessun nuovo caricamento o riordino richiesto. Le copie web vengono scelte automaticamente e aumentano di risoluzione durante lo zoom; originali e contenuti salvati restano conservati.
