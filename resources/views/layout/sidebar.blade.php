<ul class="list-group">
    <li class="list-group-item" {{ \Request::segment(1) == 'home' ? 'active' : '' }}>
        <a href="{{ url('/') }}">
            <span class="fa fa-home" data-toggle="tooltip" title="Dashboard"></span>
            <span class="list-group-item-value">Dashboard</span>
        </a>
    </li>
    <li class="list-group-item secondary-nav-item-pf {{ in_array(\Request::segment(1), ['university', 'category', 'score', 'student']) ? 'active' : '' }}"
        data-target: "#master-data">
        <a>
            <span class="fa fa-database" data-toggle="tooltip" title="Master Data"></span>
            <span class="list-group-item-value">Master Data</span>
        </a>
        <div id="master-data" class="nav-pf-secondary-nav">
            <div class="nav-item-pf-header">
                <a data-toggle="collapse-secondary-nav" class="secondary-collapse-toggle-pf"></a>
                <span>Master Data (P1 Done)</span>
            </div>

            <ul class="list-group">
                <li class="list-group-item tertiary-nav-item-pf {{ in_array(\Request::segment(1), ['configuration']) ? 'active' : '' }}"
                    data-target="#award">
                    <a>
                        <span class="list-group-item-value">Award</span>
                    </a>

                    <div id="award" class="nav-pf-tertiary-nav">
                        <div class="nav-item-pf-header">
                            <a class="tertiary-collapse-toggle-pf" data-toggle="collapse-tertiary-nav"></a>
                            <span>Award</span>
                        </div>

                        <ul class="list-group">
                            <li class="list-group-item {{ \Request::segment(1) == 'award' ? 'active' : '' }}">
                                <a href="{{ url('/award') }}">
                                    <span class="list-group-item-value">Award</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="list-group">
                            <li class="list-group-item {{ \Request::segment(1) == 'special_award' ? 'active' : '' }}">
                                <a href="{{ url('/special_award') }}">
                                    <span class="list-group-item-value">Special Award</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>

            <ul class="list-group">
                <li class="list-group-item tertiary-nav-item-pf {{ in_array(\Request::segment(1), ['configuration']) ? 'active' : '' }}"
                    data-target="#category">
                    <a>
                        <span class="list-group-item-value">Category</span>
                    </a>

                    <div id="category" class="nav-pf-tertiary-nav">
                        <div class="nav-item-pf-header">
                            <a class="tertiary-collapse-toggle-pf" data-toggle="collapse-tertiary-nav"></a>
                            <span>Category</span>
                        </div>

                        <ul class="list-group">
                            <li class="list-group-item {{ \Request::segment(1) == 'category' ? 'active' : '' }}">
                                <a href="{{ url('/category') }}">
                                    <span class="list-group-item-value">Category</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="list-group">
                            <li
                                class="list-group-item {{ \Request::segment(1) == 'category_competition' ? 'active' : '' }}">
                                <a href="{{ url('/category_competition') }}">
                                    <span class="list-group-item-value">Category Competition</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>

            <ul class="list-group">
                <li class="list-group-item tertiary-nav-item-pf {{ in_array(\Request::segment(1), ['configuration']) ? 'active' : '' }}"
                    data-target="#ceremony_slide">
                    <a>
                        <span class="list-group-item-value">Ceremony Slide</span>
                    </a>

                    <div id="unpar_scholar" class="nav-pf-tertiary-nav">
                        <div class="nav-item-pf-header">
                            <a class="tertiary-collapse-toggle-pf" data-toggle="collapse-tertiary-nav"></a>
                            <span>Ceremony Slide</span>
                        </div>

                        <ul class="list-group">
                            <li class="list-group-item {{ \Request::segment(1) == 'vote_result' ? 'active' : '' }}">
                                <a href="{{ url('/ceremony_slide') }}">
                                    <span class="list-group-item-value">Ceremony Slide</span>
                                </a>
                            </li>
                        </ul>

                        <ul class="list-group">
                            <li class="list-group-item {{ \Request::segment(1) == 'vote_result' ? 'active' : '' }}">
                                <a href="{{ url('/ceremonyslide_song') }}">
                                    <span class="list-group-item-value">Ceremony Slide Song</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>

            <ul class="list-group">
                <li class="list-group-item tertiary-nav-item-pf {{ in_array(\Request::segment(1), ['configuration']) ? 'active' : '' }}"
                    data-target="#competition">
                    <a>
                        <span class="list-group-item-value">Competition</span>
                    </a>

                    <div id="competition" class="nav-pf-tertiary-nav">
                        <div class="nav-item-pf-header">
                            <a class="tertiary-collapse-toggle-pf" data-toggle="collapse-tertiary-nav"></a>
                            <span>Competition</span>
                        </div>

                        <ul class="list-group">
                            <li class="list-group-item {{ \Request::segment(1) == 'competition' ? 'active' : '' }}">
                                <a href="{{ url('/competition') }}">
                                    <span class="list-group-item-value">Competition</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="list-group">
                            <li
                                class="list-group-item {{ \Request::segment(1) == 'competition_type' ? 'active' : '' }}">
                                <a href="{{ url('/competition_type') }}">
                                    <span class="list-group-item-value">Competition Type</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="list-group">
                            <li class="list-group-item {{ \Request::segment(1) == 'event_schedule' ? 'active' : '' }}">
                                <a href="{{ url('/event_schedule') }}">
                                    <span class="list-group-item-value">Event Schedule</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="list-group">
                            <li class="list-group-item {{ \Request::segment(1) == 'round_type' ? 'active' : '' }}">
                                <a href="{{ url('/round_type') }}">
                                    <span class="list-group-item-value">Round Type</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>

            <ul class="list-group">
                <li class="list-group-item tertiary-nav-item-pf {{ in_array(\Request::segment(1), ['configuration']) ? 'active' : '' }}"
                    data-target="#participant">
                    <a>
                        <span class="list-group-item-value">Education Program</span>
                    </a>

                    <div id="education_program" class="nav-pf-tertiary-nav">
                        <div class="nav-item-pf-header">
                            <a class="tertiary-collapse-toggle-pf" data-toggle="collapse-tertiary-nav"></a>
                            <span>Education Program</span>
                        </div>

                        <ul class="list-group">
                            <li
                                class="list-group-item {{ \Request::segment(1) == 'education_program' ? 'active' : '' }}">
                                <a href="{{ url('/education_program') }}">
                                    <span class="list-group-item-value">Education Program</span>
                                </a>
                            </li>
                        </ul>

                        <ul class="list-group">
                            <li class="list-group-item {{ \Request::segment(1) == 'event_edupro' ? 'active' : '' }}">
                                <a href="{{ url('/event_edupro') }}">
                                    <span class="list-group-item-value">Event Edupro</span>
                                </a>
                            </li>
                        </ul>

                        <ul class="list-group">
                            <li
                                class="list-group-item {{ \Request::segment(1) == 'event_edupro_participant' ? 'active' : '' }}">
                                <a href="{{ url('/event_edupro_participant') }}">
                                    <span class="list-group-item-value">Edu Pro Participant</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
            <ul class="list-group">
                <li class="list-group-item tertiary-nav-item-pf {{ in_array(\Request::segment(1), ['configuration']) ? 'active' : '' }}"
                    data-target="#festival">
                    <a>
                        <span class="list-group-item-value">Festival</span>
                    </a>

                    <div id="festival" class="nav-pf-tertiary-nav">
                        <div class="nav-item-pf-header">
                            <a class="tertiary-collapse-toggle-pf" data-toggle="collapse-tertiary-nav"></a>
                            <span>Festival</span>
                        </div>

                        <ul class="list-group">
                            <li class="list-group-item {{ \Request::segment(1) == 'festival' ? 'active' : '' }}">
                                <a href="{{ url('/festival') }}">
                                    <span class="list-group-item-value">Festival</span>
                                </a>
                            </li>
                        </ul>

                        <ul class="list-group">
                            <li
                                class="list-group-item {{ \Request::segment(1) == 'event_festival' ? 'active' : '' }}">
                                <a href="{{ url('/event_festival') }}">
                                    <span class="list-group-item-value">Event Festival</span>
                                </a>
                            </li>
                        </ul>

                        <ul class="list-group">
                            <li class="list-group-item {{ \Request::segment(1) == 'noncompe' ? 'active' : '' }}">
                                <a href="{{ url('/noncompe') }}">
                                    <span class="list-group-item-value">Non Competition</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>

            <ul class="list-group">
                <li class="list-group-item tertiary-nav-item-pf {{ in_array(\Request::segment(1), ['configuration']) ? 'active' : '' }}"
                    data-target="#participant">
                    <a>
                        <span class="list-group-item-value">Jury</span>
                    </a>

                    <div id="jury" class="nav-pf-tertiary-nav">
                        <div class="nav-item-pf-header">
                            <a class="tertiary-collapse-toggle-pf" data-toggle="collapse-tertiary-nav"></a>
                            <span>Jury</span>
                        </div>

                        <ul class="list-group">
                            <li class="list-group-item {{ \Request::segment(1) == 'jury' ? 'active' : '' }}">
                                <a href="{{ url('/jury') }}">
                                    <span class="list-group-item-value">Jury</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="list-group">
                            <li
                                class="list-group-item {{ \Request::segment(1) == 'jury_competition' ? 'active' : '' }}">
                                <a href="{{ url('/jury_competition') }}">
                                    <span class="list-group-item-value">Jury Competition</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>

            <ul class="list-group">
                <li class="list-group-item tertiary-nav-item-pf {{ in_array(\Request::segment(1), ['configuration']) ? 'active' : '' }}"
                    data-target="#location">
                    <a>
                        <span class="list-group-item-value">Location</span>
                    </a>

                    <div id="location" class="nav-pf-tertiary-nav">
                        <div class="nav-item-pf-header">
                            <a class="tertiary-collapse-toggle-pf" data-toggle="collapse-tertiary-nav"></a>
                            <span>Location</span>
                        </div>

                        <ul class="list-group">
                            <li class="list-group-item {{ \Request::segment(1) == 'country' ? 'active' : '' }}">
                                <a href="{{ url('/country') }}">
                                    <span class="list-group-item-value">Country</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="list-group">
                            <li class="list-group-item {{ \Request::segment(1) == 'province' ? 'active' : '' }}">
                                <a href="{{ url('/province') }}">
                                    <span class="list-group-item-value">Province</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="list-group">
                            <li class="list-group-item {{ \Request::segment(1) == 'city' ? 'active' : '' }}">
                                <a href="{{ url('/city') }}">
                                    <span class="list-group-item-value">City</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>

            <ul class="list-group">
                <li class="list-group-item tertiary-nav-item-pf {{ in_array(\Request::segment(1), ['configuration']) ? 'active' : '' }}"
                    data-target="#participant">
                    <a>
                        <span class="list-group-item-value">Participant</span>
                    </a>

                    <div id="participant" class="nav-pf-tertiary-nav">
                        <div class="nav-item-pf-header">
                            <a class="tertiary-collapse-toggle-pf" data-toggle="collapse-tertiary-nav"></a>
                            <span>Participant</span>
                        </div>

                        <ul class="list-group">
                            <li class="list-group-item {{ \Request::segment(1) == 'participant' ? 'active' : '' }}">
                                <a href="{{ url('/participant') }}">
                                    <span class="list-group-item-value">Participant</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="list-group">
                            <li
                                class="list-group-item {{ \Request::segment(1) == 'participant_category' ? 'active' : '' }}">
                                <a href="{{ url('/participant_category') }}">
                                    <span class="list-group-item-value">Participant Category</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="list-group">
                            <li class="list-group-item {{ \Request::segment(1) == 'conductor' ? 'active' : '' }}">
                                <a href="{{ url('/conductor') }}">
                                    <span class="list-group-item-value">Conductor</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="list-group">
                            <li class="list-group-item {{ \Request::segment(1) == 'song' ? 'active' : '' }}">
                                <a href="{{ url('/song') }}">
                                    <span class="list-group-item-value">Song</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="list-group">
                            <li class="list-group-item {{ \Request::segment(1) == 'song' ? 'active' : '' }}">
                                <a href="{{ url('/parcat_list') }}">
                                    <span class="list-group-item-value">Parcat ID Collection</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
            <ul class="list-group">
                <li class="list-group-item tertiary-nav-item-pf {{ in_array(\Request::segment(1), ['configuration']) ? 'active' : '' }}"
                    data-target="#score">
                    <a>
                        <span class="list-group-item-value">Event Result</span>
                    </a>

                    <div id="score" class="nav-pf-tertiary-nav">
                        <div class="nav-item-pf-header">
                            <a class="tertiary-collapse-toggle-pf" data-toggle="collapse-tertiary-nav"></a>
                            <span>Event Result</span>
                        </div>

                        <ul class="list-group">
                            <li class="list-group-item {{ \Request::segment(1) == 'score' ? 'active' : '' }}">
                                <a href="{{ url('/score') }}">
                                    <span class="list-group-item-value">Score</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="list-group">
                            <li class="list-group-item {{ \Request::segment(1) == 'medal' ? 'active' : '' }}">
                                <a href="{{ url('/medal') }}">
                                    <span class="list-group-item-value">Medal</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
            <ul class="list-group">
                <li class="list-group-item tertiary-nav-item-pf {{ in_array(\Request::segment(1), ['configuration']) ? 'active' : '' }}"
                    data-target="#unpar_scholar">
                    <a>
                        <span class="list-group-item-value">Scholarship</span>
                    </a>

                    <div id="unpar_scholar" class="nav-pf-tertiary-nav">
                        <div class="nav-item-pf-header">
                            <a class="tertiary-collapse-toggle-pf" data-toggle="collapse-tertiary-nav"></a>
                            <span>Scholarship</span>
                        </div>

                        <ul class="list-group">
                            <li class="list-group-item {{ \Request::segment(1) == 'unpar_scholar' ? 'active' : '' }}">
                                <a href="{{ url('/unpar_scholar') }}">
                                    <span class="list-group-item-value">Unpar Scholarship</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
            <ul class="list-group">
                <li class="list-group-item tertiary-nav-item-pf {{ in_array(\Request::segment(1), ['configuration']) ? 'active' : '' }}"
                    data-target="#venue">
                    <a>
                        <span class="list-group-item-value">Venue</span>
                    </a>

                    <div id="venue" class="nav-pf-tertiary-nav">
                        <div class="nav-item-pf-header">
                            <a class="tertiary-collapse-toggle-pf" data-toggle="collapse-tertiary-nav"></a>
                            <span>Venue</span>
                        </div>

                        <ul class="list-group">
                            <li class="list-group-item {{ \Request::segment(1) == 'venue' ? 'active' : '' }}">
                                <a href="{{ url('/venue') }}">
                                    <span class="list-group-item-value">Venue</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="list-group">
                            <li
                                class="list-group-item {{ \Request::segment(1) == 'competition_venue' ? 'active' : '' }}">
                                <a href="{{ url('/competition_venue') }}">
                                    <span class="list-group-item-value">Competition Venue</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </li>
    <li class="list-group-item secondary-nav-item-pf">
        <a>
            <span class="fa fa-file-powerpoint-o" data-toggle="tooltip" title="Generate PPT"></span>
            <span class="list-group-item-value">Generate PPT</span>
        </a>
        <div id="master-data" class="nav-pf-secondary-nav">
            <div class="nav-item-pf-header">
                <a data-toggle="collapse-secondary-nav" class="secondary-collapse-toggle-pf"></a>
                <span>Generate PPT</span>
            </div>
            <ul class="list-group">
                <li class="list-group-item {{ in_array(\Request::segment(1), ['configuration']) ? 'active' : '' }}"
                    data-target="#location">
                    <a href="{{ url('/awarding') }}">
                        <span class="list-group-item-value">Awarding</span>
                    </a>
                </li>
                <li class="list-group-item {{ in_array(\Request::segment(1), ['configuration']) ? 'active' : '' }}"
                    data-target="#location">
                    <a href="{{ url('/ceremony') }}">
                        <span class="list-group-item-value">Ceremony</span>
                    </a>
                </li>
                <li class="list-group-item {{ in_array(\Request::segment(1), ['configuration']) ? 'active' : '' }}"
                    data-target="#location">
                    <a href="{{ url('/performance_order') }}">
                        <span class="list-group-item-value">Performance Order</span>
                    </a>
                </li>
                <li class="list-group-item {{ in_array(\Request::segment(1), ['configuration']) ? 'active' : '' }}"
                    data-target="#location">
                    <a href="{{ url('/generate_noncompe') }}">
                        <span class="list-group-item-value">Non Competition</span>
                    </a>
                </li>
            </ul>
        </div>
    </li>

    @if (auth()->user() && auth()->user()->authorize('configuration'))
        <li class="list-group-item secondary-nav-item-pf">
            <a>
                <span class="fa fa-cog" data-toggle="tooltip" title="Configuration"></span>
                <span class="list-group-item-value">Configuration</span>
            </a>
            <div id="master-data" class="nav-pf-secondary-nav">
                <div class="nav-item-pf-header">
                    <a data-toggle="collapse-secondary-nav" class="secondary-collapse-toggle-pf"></a>
                    <span>Configuration (P1 Done)</span>
                </div>
                <ul class="list-group">
                    <li class="list-group-item {{ in_array(\Request::segment(1), ['configuration']) ? 'active' : '' }}"
                        data-target="#location">
                        <a href="{{ url('/user') }}">
                            <span class="list-group-item-value">User</span>
                        </a>
                    </li>
                    <li class="list-group-item {{ in_array(\Request::segment(1), ['configuration']) ? 'active' : '' }}"
                        data-target="#location">
                        <a href="{{ url('/role') }}">
                            <span class="list-group-item-value">Role</span>
                        </a>
                    </li>
                </ul>
            </div>
        </li>
    @endif
</ul>
