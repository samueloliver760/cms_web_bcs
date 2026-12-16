<?php

/* Roles yg ada per 16/11/2026
    RS-0001 = Admin - Full akses ke CMS
    RS-0002 = Viewer - Hanya dapat lihat data, tidak bisa melakukan modifikasi
    RS-0003 = Contributor - Hanya dapat menambah data baik lewat Create maupun Import, tidak bisa melakukan modifikasi

*/

return [
    'on' => true,

    'RS-0001' => [
        'home',
        'configuration',

        // Module #1: Competition Types
        'comptype.index',
        'comptype.create',
        'comptype.edit',
        'comptype.delete',
        'comptype.import',

        // Module #2: Round Types
        'roundtype.index',
        'roundtype.create',
        'roundtype.edit',
        'roundtype.delete',
        'roundtype.import',

        // Module #3: Award
        'award.index',
        'award.create',
        'award.edit',
        'award.delete',
        'award.import',

        // Module #4: Education Program
        'edupro.index',
        'edupro.create',
        'edupro.edit',
        'edupro.delete',
        'edupro.import',

        // Module #5: Festival
        'festival.index',
        'festival.create',
        'festival.edit',
        'festival.delete',
        'festival.import',

        // Module #6: Conductor
        'conductor.index',
        'conductor.create',
        'conductor.edit',
        'conductor.delete',
        'conductor.import',

        // Module #7: Category
        'category.index',
        'category.create',
        'category.edit',
        'category.delete',
        'category.import',

        // Module #8: Participant
        'participant.index',
        'participant.create',
        'participant.edit',
        'participant.delete',
        'participant.import',
        'participant.history',

        // Module #9: Province
        'province.index',
        'province.create',
        'province.edit',
        'province.delete',
        'province.import',

        // Module #10: Country
        'country.index',
        'country.create',
        'country.edit',
        'country.delete',
        'country.import',

        // Module #11: Song
        'song.index',
        'song.create',
        'song.edit',
        'song.delete',
        'song.import',

        // Module #12: Jury
        'jury.index',
        'jury.create',
        'jury.edit',
        'jury.delete',
        'jury.import',

        // Module #13: Competition
        'competition.index',
        'competition.create',
        'competition.edit',
        'competition.delete',
        'competition.import',

        // Module #14: Unpar Scholarship
        'unpar_scholar.index',
        'unpar_scholar.create',
        'unpar_scholar.edit',
        'unpar_scholar.delete',
        'unpar_scholar.import',

        // Module #15: Medal
        'medal.index',
        'medal.create',
        'medal.edit',
        'medal.delete',
        'medal.import',

        // Module #16: Score
        'score.index',
        'score.create',
        'score.edit',
        'score.delete',
        'score.import',

        // Module #17: Special Award
        'special_award.index',
        'special_award.create',
        'special_award.edit',
        'special_award.delete',
        'special_award.import',

        // Module #18: City
        'city.index',
        'city.create',
        'city.edit',
        'city.delete',
        'city.import',

        // Module #19: Participant Category
        'parcat.index',
        'parcat.create',
        'parcat.edit',
        'parcat.delete',
        'parcat.import',

        // Module #20: Event Schedule
        'event_schedule.index',
        'event_schedule.create',
        'event_schedule.edit',
        'event_schedule.delete',
        'event_schedule.import',

        // Module #21: Jury Competition
        'jury_competition.index',
        'jury_competition.create',
        'jury_competition.edit',
        'jury_competition.delete',
        'jury_competition.import',

        // Module #22: Category Competition
        'category_competition.index',
        'category_competition.create',
        'category_competition.edit',
        'category_competition.delete',
        'category_competition.import',

        // Module #23: Event Education Program
        'evedupro.index',
        'evedupro.create',
        'evedupro.edit',
        'evedupro.delete',
        'evedupro.import',

        // Module #24: Competition Venue
        'compvenue.index',
        'compvenue.create',
        'compvenue.edit',
        'compvenue.delete',
        'compvenue.import',

        // Module #25: Role
        'role.index',
        'role.create',
        'role.edit',
        'role.delete',
        'role.import',

        // Module #26: User
        'user.index',
        'user.create',
        'user.edit',
        'user.delete',
        'user.import',

        // Module #27: Event Edupro Participant
        'edupropar.index',
        'edupropar.create',
        'edupropar.edit',
        'edupropar.delete',
        'edupropar.import',

        // Module #28: Ceremony Slide
        'ceremony_slide.index',
        'ceremony_slide.create',
        'ceremony_slide.edit',
        'ceremony_slide.delete',
        'ceremony_slide.import',

        // Module #29: Event Festival
        'evfestival.index',
        'evfestival.create',
        'evfestival.edit',
        'evfestival.delete',
        'evfestival.import',

        // Module #30: Non Competition
        'noncompe.index',
        'noncompe.create',
        'noncompe.edit',
        'noncompe.delete',
        'noncompe.import',

        // Module #31: Ceremony Slide
        'ceremony_slide_song.index',
        'ceremony_slide_song.create',
        'ceremony_slide_song.edit',
        'ceremony_slide_song.delete',
        'ceremony_slide_song.import',

        // Module #32: Venue
        'venue.index',
        'venue.create',
        'venue.edit',
        'venue.delete',
        'venue.import',
    ],

    'RS-0002' => [
        'home',

        // Module #1: Competition Types
        'comptype.index',

        // Module #2: Round Types
        'roundtype.index',

        // Module #3: Award
        'award.index',

        // Module #4: Education Program
        'edupro.index',

        // Module #5: Festival
        'festival.index',

        // Module #6: Conductor
        'conductor.index',

        // Module #7: Category
        'category.index',

        // Module #8: Participant
        'participant.index',
        'participant.history',

        // Module #9: Province
        'province.index',

        // Module #10: Country
        'country.index',

        // Module #11: Song
        'song.index',

        // Module #12: Jury
        'jury.index',

        // Module #13: Competition
        'competition.index',

        // Module #14: Unpar Scholarship
        'unpar_scholar.index',

        // Module #15: Medal
        'medal.index',

        // Module #16: Score
        'score.index',

        // Module #17: Special Award
        'special_award.index',

        // Module #18: City
        'city.index',

        // Module #19: Participant Category
        'parcat.index',

        // Module #20: Event Schedule
        'event_schedule.index',

        // Module #21: Jury Competition
        'jury_competition.index',

        // Module #22: Category Competition
        'category_competition.index',

        // Module #23: Event Education Program
        'evedupro.index',

        // Module #24: Competition Venue
        'compvenue.index',

        // Module #27: Event Edupro Participant
        'edupropar.index',

        // Module #28: Ceremony Slide
        'ceremony_slide.index',

        // Module #29: Event Festival
        'evfestival.index',

        // Module #30: Non Competition
        'noncompe.index',

        // Module #31: Ceremony Slide
        'ceremony_slide_song.index',

        // Module #32: Venue
        'venue.index',
    ]
];
