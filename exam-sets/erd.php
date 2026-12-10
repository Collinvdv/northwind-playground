<?php
/**
 * Exam ERD: one design assignment ('type' => 'erd'), shown on exam-erd.php.
 * A briefing only: no table names, no column names, no hints. The student
 * decides on the entities, attributes, keys and relationships.
 * The briefing is given twice: in English and in Dutch.
 * 'feedback' => false: the Save button stores the drawing without a verdict
 * (a verdict would name what differs from the model design). The names are
 * free, so the automatic score is 0: grade it on exam-admin.php?set=erd, where
 * the student's diagram stands next to the model design below (7 tables).
 */

return [
    'title' => 'Exam: ERD',
    // Needed to log in; the teacher can change it or close the exam on exam-admin.php?set=erd.
    'password' => 'erd2026',
    'intro' => '<p>One assignment: design the database for the case below as an ERD. '
        . 'There is no automatic check. Your drawing is saved automatically and with <strong>Save</strong>; '
        . 'press <strong>Submit exam</strong> when you are done.</p>'
        . '<p lang="nl"><em>Nederlands:</em> Eén opdracht: ontwerp de databank voor de onderstaande casus als ERD. '
        . 'Er is geen automatische controle. Je tekening wordt automatisch bewaard en met <strong>Save</strong>; '
        . 'druk op <strong>Submit exam</strong> als je klaar bent.</p>',
    'exercises' => [
        [
            'type'     => 'erd',
            'title'    => 'Spotify mini',
            'points'   => 20,
            'feedback' => false,
            'task'     => '<h3>English</h3>'
                . '<p><strong>Spotify mini</strong> is a small music streaming service that needs a database.</p>'
                . '<p>The service offers music by artists. Of an artist it keeps the name and the country they come from. '
                . 'Artists release albums: an album has a title and a release date and is made by one artist. '
                . 'Every track is on exactly one album. Of a track the service keeps the title, the length in seconds and whether the lyrics are explicit.</p>'
                . '<p>People who want to listen sign up as a user with a user name and an e-mail address; the service remembers the day they signed up. '
                . 'Every user is on one subscription plan, for example Free or Premium. A plan has a name and a monthly price.</p>'
                . '<p>Users make playlists. A playlist belongs to the user who made it, has a name and is public or private. '
                . 'A playlist holds many tracks and the same track can be in many playlists. '
                . 'The tracks of a playlist are in a fixed order, and the service keeps the moment a track was added to the playlist.</p>'
                . '<p>Design the database for this case. A complete design has entities with their attributes and data types, primary keys, foreign keys, '
                . 'and relationships with the right ends (one or many).</p>'
                . '<h3 lang="nl">Nederlands</h3>'
                . '<div lang="nl">'
                . '<p><strong>Spotify mini</strong> is een kleine muziekstreamingdienst die een databank nodig heeft.</p>'
                . '<p>De dienst biedt muziek van artiesten aan. Van een artiest houdt ze de naam bij en het land waar die vandaan komt. '
                . 'Artiesten brengen albums uit: een album heeft een titel en een releasedatum en is gemaakt door één artiest. '
                . 'Elk nummer staat op precies één album. Van een nummer houdt de dienst de titel bij, de lengte in seconden en of de tekst expliciet is.</p>'
                . '<p>Wie wil luisteren, registreert zich als gebruiker met een gebruikersnaam en een e-mailadres; de dienst onthoudt de dag van registratie. '
                . 'Elke gebruiker heeft één abonnement, bijvoorbeeld Free of Premium. Een abonnement heeft een naam en een maandprijs.</p>'
                . '<p>Gebruikers maken afspeellijsten. Een afspeellijst hoort bij de gebruiker die ze gemaakt heeft, heeft een naam en is openbaar of privé. '
                . 'Een afspeellijst bevat veel nummers en hetzelfde nummer kan in veel afspeellijsten staan. '
                . 'De nummers van een afspeellijst staan in een vaste volgorde, en de dienst houdt het moment bij waarop een nummer aan de afspeellijst werd toegevoegd.</p>'
                . '<p>Ontwerp de databank voor deze casus. Een volledig ontwerp heeft entiteiten met hun attributen en datatypes, primaire sleutels, vreemde sleutels '
                . 'en relaties met de juiste uiteinden (één of veel).</p>'
                . '</div>',
            'solution' => "Artists: ArtistID int PK, Name varchar, Country varchar\n"
                . "Albums: AlbumID int PK, Title varchar, ReleaseDate date, ArtistID int > Artists\n"
                . "Tracks: TrackID int PK, Title varchar, Seconds int, Explicit boolean, AlbumID int > Albums\n"
                . "PlaylistTracks: PlaylistID int PK > Playlists, TrackID int PK > Tracks, Position int, AddedAt datetime\n"
                . "Playlists: PlaylistID int PK, Name varchar, IsPublic boolean, UserID int > Users\n"
                . "Users: UserID int PK, UserName varchar, Email varchar, JoinedOn date, PlanID int > Plans\n"
                . "+ Plans: PlanID int PK, Name varchar, MonthlyPrice decimal",
        ],
    ],
];
