@extends('layouts.dashboard')

@section('title', 'Work Notes - Doc Tracker')

@section('content')
<div class="page-header mb-3">
    <h3 class="fw-bold mb-2">Work Notes</h3>
    <ul class="breadcrumbs mb-0">
        <li class="nav-home">
            <a href="{{ route('products.index') }}">
                <i class="icon-home"></i>
            </a>
        </li>
        <li class="separator">
            <i class="icon-arrow-right"></i>
        </li>
        <li class="nav-item">
            <a href="#">Operations</a>
        </li>
        <li class="separator">
            <i class="icon-arrow-right"></i>
        </li>
        <li class="nav-item">
            <a href="#">Work Notes</a>
        </li>
    </ul>
</div>

@if($state === 'setup_pin')
<!-- ========================================== -->
<!-- PIN SECURITY INITIAL SETUP SCREEN          -->
<!-- ========================================== -->
<div id="pinSecurityScreen" class="pin-screen-container">
    <div class="pin-card">
        <!-- Badge icon -->
        <div class="pin-badge pin-badge-setup">
            <i class="fas fa-key"></i>
        </div>

        <!-- Typography -->
        <h3 class="pin-title">Security PIN Setup</h3>
        <p class="pin-subtitle">Create a 4-digit security PIN to initialize the Work Notes</p>

        <!-- Alert message container -->
        <div id="pinAlert" class="alert alert-danger pin-alert d-none"></div>

        <!-- Visual PIN Dots -->
        <div class="pin-dots-wrap" id="pinDots">
            <div class="pin-dot" id="dot-0"></div>
            <div class="pin-dot" id="dot-1"></div>
            <div class="pin-dot" id="dot-2"></div>
            <div class="pin-dot" id="dot-3"></div>
        </div>

        <!-- Hidden Form for submission -->
        <form id="pinForm" method="POST" action="{{ route('chat.setupPin') }}">
            @csrf
            <input type="password" id="pinInput" name="pin" maxlength="4" pattern="\d*" inputmode="numeric" style="display: none;" autocomplete="off">
        </form>

        <!-- Keypad -->
        <div class="pin-keypad">
            @foreach([1, 2, 3, 4, 5, 6, 7, 8, 9] as $num)
                <button type="button" class="btn btn-pin-num" onclick="enterDigit('{{ $num }}')">{{ $num }}</button>
            @endforeach
            <button type="button" class="btn btn-pin-action text-danger" onclick="clearPin()" title="Clear PIN" aria-label="Clear PIN">
                <i class="fas fa-undo"></i>
            </button>
            <button type="button" class="btn btn-pin-num" onclick="enterDigit('0')">0</button>
            <button type="button" class="btn btn-pin-action text-secondary" onclick="backspacePin()" title="Backspace" aria-label="Backspace">
                <i class="fas fa-backspace"></i>
            </button>
        </div>

        <!-- Action Button -->
        <button type="button" id="btnSubmitPin" class="btn btn-pin-unlock" onclick="submitPin()">
            <i class="fas fa-unlock-alt me-2"></i> Set PIN &amp; Continue
        </button>
    </div>
</div>
@else
<!-- ========================================== -->
<!-- PIN SECURITY VERIFICATION SCREEN           -->
<!-- ========================================== -->
<div id="pinSecurityScreen" class="pin-screen-container {{ $isUnlocked ? 'd-none' : '' }}">
    <div class="pin-card">
        <!-- Badge icon -->
        <div class="pin-badge">
            <i class="fas fa-lock"></i>
        </div>

        <!-- Typography -->
        <h3 class="pin-title">Security Verification</h3>
        <p class="pin-subtitle">Enter your 4-digit PIN code to access the Work Notes</p>

        <!-- Alert message container -->
        <div id="pinAlert" class="alert alert-danger pin-alert d-none"></div>

        <!-- Visual PIN Dots -->
        <div class="pin-dots-wrap" id="pinDots">
            <div class="pin-dot" id="dot-0"></div>
            <div class="pin-dot" id="dot-1"></div>
            <div class="pin-dot" id="dot-2"></div>
            <div class="pin-dot" id="dot-3"></div>
        </div>

        <!-- Hidden Form for submission -->
        <form id="pinForm" method="POST" action="{{ route('chat.verifyPin') }}">
            @csrf
            <input type="password" id="pinInput" name="pin" maxlength="4" pattern="\d*" inputmode="numeric" style="display: none;" autocomplete="off">
        </form>

        <!-- Keypad -->
        <div class="pin-keypad">
            @foreach([1, 2, 3, 4, 5, 6, 7, 8, 9] as $num)
                <button type="button" class="btn btn-pin-num" onclick="enterDigit('{{ $num }}')">{{ $num }}</button>
            @endforeach
            <button type="button" class="btn btn-pin-action text-danger" onclick="clearPin()" title="Clear PIN" aria-label="Clear PIN">
                <i class="fas fa-undo"></i>
            </button>
            <button type="button" class="btn btn-pin-num" onclick="enterDigit('0')">0</button>
            <button type="button" class="btn btn-pin-action text-secondary" onclick="backspacePin()" title="Backspace" aria-label="Backspace">
                <i class="fas fa-backspace"></i>
            </button>
        </div>

        <!-- Action Button -->
        <button type="button" id="btnSubmitPin" class="btn btn-pin-unlock" onclick="submitPin()">
            <i class="fas fa-unlock-alt me-2"></i> Verify &amp; Unlock
        </button>
    </div>
</div>

<!-- ========================================== -->
<!-- WORK NOTES      -->
<!-- ========================================== -->
<div id="chatPageWrapper" class="chat-page-wrapper {{ $isUnlocked ? '' : 'd-none' }}" style="{{ $isUnlocked ? '' : 'display: none !important;' }}">
    <!-- SAVED NOTES (main page after PIN) -->
    <div class="card shadow-sm border wn-notes-card" id="notesPanel">
        <div class="card-header telegram-header text-white py-0 px-2 px-sm-3 flex-shrink-0 mt-0">
            <div class="d-flex align-items-center justify-content-between flex-nowrap gap-2 w-100" style="height:56px;">
                <div class="min-w-0">
                    <h4 class="card-title text-white mb-0 fs-6 fw-bold">Work Notes</h4>
                    <div class="text-white-50" style="font-size:.7rem;" id="notesCount">Saved notes</div>
                </div>
                <div class="d-flex align-items-center gap-1.5 flex-nowrap ms-auto">
                    <a href="{{ route('dashboard') }}" class="btn btn-telegram-header" title="Back to home" aria-label="Back to home">
                        <i class="fas fa-home"></i> <span class="d-none d-sm-inline ms-1">Home</span>
                    </a>
                    <button type="button" class="btn btn-telegram-header btn-chat-dark-blue" onclick="flipToChat()" title="Open chat" aria-label="Open chat">
                        <i class="fas fa-comments"></i> <span class="ms-1">Chat</span>
                    </button>
                    <button type="button" class="btn btn-telegram-header" onclick="newNote()" title="New note" aria-label="New note">
                        <i class="fas fa-plus"></i> <span class="d-none d-lg-inline ms-1">New Note</span>
                    </button>
                    <form method="POST" action="{{ route('chat.lock') }}" class="d-inline m-0">@csrf
                        <button type="submit" class="btn btn-telegram-header text-danger" title="Lock Session" aria-label="Lock session"><i class="fas fa-lock"></i></button>
                    </form>
                </div>
            </div>
        </div>
        <div class="p-2 p-sm-3 wn-notes-body">
            <input type="text" id="notesSearch" class="form-control mb-2" placeholder="Search notes..." autocomplete="off" oninput="loadNotes(this.value)">
            <div id="noteEditor" class="d-none mb-3">
                <input type="text" id="noteTitle" class="form-control mb-2" placeholder="Title" maxlength="255">
                <textarea id="noteBody" class="form-control mb-2" rows="6" placeholder="Write your note..."></textarea>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-primary btn-sm" onclick="saveNote()">Save Note</button>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="cancelNote()">Cancel</button>
                </div>
            </div>
            <div id="notesList"></div>
            <div id="notesEmpty" class="text-center py-5 d-none">
                <i class="fas fa-sticky-note fa-2x mb-2"></i>
                <div class="fw-bold">No notes yet</div>
                <div class="small opacity-75">Tap New Note to save your first note.</div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border chat-main-card d-none" id="chatMainCard">
        
        <!-- CARD HEADER (TELEGRAM THEME) -->
        <div class="card-header telegram-header text-white py-0 px-2 px-sm-3 flex-shrink-0 mt-0">
            <div class="d-flex align-items-center justify-content-between flex-nowrap gap-2 w-100 min-w-0" style="height: 56px;">
                <!-- Left Title -->
                <div class="d-flex align-items-center gap-2 min-w-0 flex-1">
                    <div class="text-truncate min-w-0">
                        <h4 class="card-title text-white mb-0 fs-6 fw-bold text-truncate" style="letter-spacing: -0.2px;">
                            <span class="d-none d-sm-inline">Work Notes</span>
                            <span class="d-sm-none">Work Notes</span>
                        </h4>
                        <div class="text-white-50 d-flex align-items-center gap-1.5 text-truncate" style="font-size: 0.7rem;">
                            <span class="online-pulse-wrap flex-shrink-0" id="presencePulse" aria-hidden="true">
                                <span class="online-pulse-ring"></span>
                                <span class="online-pulse-dot" id="presenceDot"></span>
                            </span>
                            <span class="text-emerald-400 fw-semibold text-truncate" id="presenceStatusText">Loading…</span>
                            <span id="blurBadge" class="badge bg-warning text-dark px-1.5 py-0.5 ms-1 d-none flex-shrink-0" style="font-size: 0.6rem;">
                                <i class="fas fa-eye-slash me-0.5"></i> Blur
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Mobile Header Actions (< 640px, visible on mobile, hidden on sm:) -->
                <div class="d-flex d-sm-none align-items-center gap-1.5 flex-nowrap ms-auto flex-shrink-0">
                    <a href="{{ route('dashboard') }}" class="btn btn-telegram-header h-9 w-9 rounded-full d-inline-flex align-items-center justify-content-center p-0" title="Back to home" aria-label="Back to home" style="width:36px;height:36px;border-radius:9999px;"><i class="fas fa-home" style="font-size:18px;"></i></a>
                    <!-- Search Conversation Toggle Button -->
                    <button type="button" class="btn btn-telegram-header h-9 w-9 rounded-full d-inline-flex align-items-center justify-content-center p-0" onclick="flipToNotes()" title="Saved notes" aria-label="Saved notes" style="width:36px;height:36px;border-radius:9999px;"><i class="fas fa-sticky-note" style="font-size:18px;"></i></button>
                    <button type="button" class="btn btn-telegram-header h-9 w-9 rounded-full d-inline-flex align-items-center justify-content-center p-0" onclick="toggleSearch()" title="Search conversation" aria-label="Search conversation" style="width: 36px; height: 36px; border-radius: 9999px;">
                        <i class="fas fa-search" style="font-size: 18px;"></i>
                    </button>

                    <button type="button" class="btn btn-telegram-header h-9 w-9 rounded-full d-inline-flex align-items-center justify-content-center p-0" onclick="togglePrivacyBlur()" title="Privacy Blur" aria-label="Privacy Blur" style="width: 36px; height: 36px; border-radius: 9999px;">
                        <i class="fas fa-eye-slash" style="font-size: 18px;"></i>
                    </button>
                    <!-- Three-dots (⋮) Menu Button -->
                    <div class="dropdown position-relative d-inline-block">
                        <button type="button" class="btn btn-telegram-header h-9 w-9 rounded-full d-inline-flex align-items-center justify-content-center p-0" id="btnMobileHeaderMenu" onclick="toggleMobileHeaderMenu(event)" aria-expanded="false" title="More options" aria-label="More options" style="width: 36px; height: 36px; border-radius: 9999px;">
                            <i class="fas fa-ellipsis-v" style="font-size: 18px;"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark shadow border telegram-dropdown-menu mobile-header-dropdown" id="mobileHeaderDropdownMenu" aria-labelledby="btnMobileHeaderMenu">
                            <!-- White / Black Background Theme Toggle -->
                            <li>
                                <a class="dropdown-item d-flex align-items-center px-3" href="javascript:void(0)" onclick="toggleChatTheme(); closeMobileHeaderMenu();" style="height: 44px; font-size: 0.9rem;">
                                    <i class="fas fa-sun me-2.5 text-warning" id="mobileThemeIcon" style="width: 20px; text-align: center;"></i>
                                    <span id="mobileThemeText">White BG</span>
                                </a>
                            </li>
                            <!-- Privacy Blur Toggle -->
                            <li>
                                <a class="dropdown-item d-flex align-items-center px-3" href="javascript:void(0)" onclick="togglePrivacyBlur(); closeMobileHeaderMenu();" style="height: 44px; font-size: 0.9rem;">
                                    <i class="fas fa-eye-slash me-2.5 text-info" id="mobileBlurIcon" style="width: 20px; text-align: center;"></i>
                                    <span id="mobileBlurText">Privacy Blur Mode</span>
                                </a>
                            </li>
                            <!-- Sound Toggle -->
                            <li>
                                <a class="dropdown-item d-flex align-items-center px-3" href="javascript:void(0)" onclick="toggleSound(); closeMobileHeaderMenu();" style="height: 44px; font-size: 0.9rem;">
                                    <i class="fas fa-volume-up me-2.5 text-info" id="mobileSoundIcon" style="width: 20px; text-align: center;"></i>
                                    <span id="mobileSoundText">Sound: Enabled</span>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center px-3" href="javascript:void(0)" onclick="confirmClearChat(); closeMobileHeaderMenu();" style="height: 44px; font-size: 0.9rem;">
                                    <i class="fas fa-trash-alt me-2.5 text-danger" style="width: 20px; text-align: center;"></i>
                                    <span>Clear Work Notes</span>
                                </a>
                            </li>
                            <!-- Settings Modal Trigger -->
                            <li>
                                <a class="dropdown-item d-flex align-items-center px-3" href="javascript:void(0)" onclick="closeMobileHeaderMenu();" data-bs-toggle="modal" data-bs-target="#chatSettingsModal" style="height: 44px; font-size: 0.9rem;">
                                    <i class="fas fa-sliders-h me-2.5 text-secondary" style="width: 20px; text-align: center;"></i>
                                    <span>Settings & Customization</span>
                                </a>
                            </li>
                            <!-- Lock Session -->
                            <li>
                                <form method="POST" action="{{ route('chat.lock') }}" class="m-0 p-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item d-flex align-items-center px-3 text-danger" style="height: 44px; font-size: 0.9rem; width: 100%; border: none; background: transparent;">
                                        <i class="fas fa-lock me-2.5 text-danger" style="width: 20px; text-align: center;"></i>
                                        <span>Lock Session</span>
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Desktop Toolbar Buttons (Visible on sm: and above, hidden on mobile) -->
                <div class="d-none d-sm-flex align-items-center gap-1.5 flex-nowrap ms-auto flex-shrink-0">
                    <a href="{{ route('dashboard') }}" class="btn btn-telegram-header" title="Back to home" aria-label="Back to home"><i class="fas fa-home"></i> <span class="d-none d-lg-inline ms-1">Home</span></a>
                    <!-- Search Conversation Toggle Button (Visible on Mobile & Desktop) -->
                    <button type="button" class="btn btn-telegram-header" onclick="flipToNotes()" title="Saved notes" aria-label="Saved notes"><i class="fas fa-sticky-note"></i> <span class="d-none d-lg-inline ms-1">Notes</span></button>
                    <button type="button" class="btn btn-telegram-header" id="btnToggleSearch" onclick="toggleSearch()" title="Search conversation" aria-label="Search conversation">
                        <i class="fas fa-search" id="searchHeaderIcon"></i>
                    </button>

                    <!-- Desktop Extra Buttons (Visible on tablet & desktop >= 768px, Hidden on Mobile) -->
                    <div class="d-none d-md-flex align-items-center gap-1.5">
                        <button type="button" class="btn btn-telegram-header" onclick="togglePrivacyBlur()" title="Privacy Blur" aria-label="Privacy Blur">
                            <i class="fas fa-eye-slash"></i> <span class="d-none d-lg-inline ms-1">Blur</span>
                        </button>
                        <!-- Chat Settings & Customization -->
                        <button type="button" class="btn btn-telegram-header" data-bs-toggle="modal" data-bs-target="#chatSettingsModal" title="Settings, Themes & Nicknames" aria-label="Work Notes Settings">
                            <i class="fas fa-sliders-h"></i> <span class="d-none d-lg-inline ms-1">Settings</span>
                        </button>

                        <!-- Lock Session -->
                        <form method="POST" action="{{ route('chat.lock') }}" class="d-inline m-0">
                            @csrf
                            <button type="submit" class="btn btn-telegram-header text-danger" title="Lock Session (Require PIN)" aria-label="Lock session">
                                <i class="fas fa-lock"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- SEARCH IN CONVERSATION (SLIDE-DOWN BAR) -->
        <div id="chatSearchBar" class="chat-search-bar d-none">
            <div class="d-flex align-items-center gap-2 px-3 py-1.5 w-100">
                <i class="fas fa-search text-white-50 small"></i>
                <input type="text" id="searchInput" class="form-control form-control-sm border-0 bg-transparent text-white" placeholder="Search in conversation..." oninput="handleSearch(this.value)" autocomplete="off">
                <span id="searchResultsBadge" class="badge bg-secondary text-white small d-none">0 matches</span>
                <button type="button" class="btn btn-sm text-white-50 p-0" onclick="jumpSearch(-1)" title="Previous match" aria-label="Previous match"><i class="fas fa-chevron-up"></i></button>
                <button type="button" class="btn btn-sm text-white-50 p-0" onclick="jumpSearch(1)" title="Next match" aria-label="Next match"><i class="fas fa-chevron-down"></i></button>
                <button type="button" class="btn btn-sm text-white-50 p-0" onclick="closeSearch()" title="Close search" aria-label="Close search">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        <!-- PINNED MESSAGE STICKY BANNER -->
        <div id="pinnedMessageBanner" class="pinned-banner d-none" onclick="scrollToPinnedMessage()">
            <div class="d-flex align-items-center justify-content-between w-100 px-3 py-1.5">
                <div class="d-flex align-items-center gap-2 text-truncate">
                    <i class="fas fa-thumbtack text-amber-400 small flex-shrink-0"></i>
                    <div class="text-truncate" style="font-size: 0.78rem;">
                        <span class="text-white fw-bold" id="pinnedSender">Pinned</span>: 
                        <span class="text-white-50" id="pinnedText">...</span>
                    </div>
                </div>
                <button type="button" class="btn btn-sm text-white-50 p-0 ms-2 flex-shrink-0" onclick="event.stopPropagation(); unpinCurrentMessage()" title="Unpin message">
                    <i class="fas fa-times small"></i>
                </button>
            </div>
        </div>

        <!-- CARD BODY / MESSAGES STREAM (LEFT & RIGHT SEPARATION) -->
        <div class="card-body p-2 p-sm-3 chat-messages-container flex-grow-1" id="chatContainer">
            
            <!-- Loading State -->
            <div id="loadingChat" class="py-3" aria-label="Loading messages">
                <div class="chat-skeleton" style="width:55%"></div>
                <div class="chat-skeleton ms-auto" style="width:45%"></div>
                <div class="chat-skeleton" style="width:65%"></div>
                <div class="chat-skeleton ms-auto" style="width:40%"></div>
                <p class="text-muted small mt-2 text-center d-flex align-items-center justify-content-center gap-2">Loading entries
                    <span class="loading-dots" role="status" style="width:48px"><span class="loading-dot"></span><span class="loading-dot"></span><span class="loading-dot"></span><span class="visually-hidden">Loading</span></span>
                </p>
            </div>
            <style>.chat-skeleton{height:42px;border-radius:16px;margin:10px 0;background:linear-gradient(90deg,#23262f 25%,#2e323d 50%,#23262f 75%);background-size:200% 100%;animation:chatSkel 1.2s infinite}@keyframes chatSkel{to{background-position:-200% 0}}</style>

            <!-- Empty State -->
            <div id="emptyChat" class="text-center py-5 d-none my-auto flex-column align-items-center justify-content-center">
                <div class="empty-chat-icon-wrap mb-3">
                    <div class="empty-chat-circle">
                        <i class="fas fa-comments text-primary"></i>
                    </div>
                </div>
                <h6 class="fw-bold mb-1" style="font-size: 1.05rem;">No entries yet</h6>
                <p class="small mb-0" style="opacity:.75;max-width: 260px; font-size: 0.82rem; line-height: 1.45;">
                    No entries yet. Add the first entry below.
                </p>
            </div>

            <!-- Messages Stream -->
            <div id="messagesStream"></div>
        </div>

        <!-- SCROLL DOWN FLOATING PILL -->
        <button type="button" class="btn btn-dark btn-round shadow-sm scroll-down-btn d-none" id="btnScrollBottom" onclick="scrollToBottom(true)">
            <i class="fas fa-arrow-down me-1"></i> Latest Entries
        </button>

        <!-- EMOJI PICKER DRAWER -->
        <div id="emojiPickerPopup" class="emoji-picker-drawer shadow-lg border d-none">
            <!-- Header: Clean Title & Close -->
            <div class="d-flex align-items-center justify-content-between p-2 border-bottom bg-dark drawer-main-nav flex-shrink-0">
                <span class="text-white fw-bold small ps-1" id="emojiDrawerTitle">
                    <i class="far fa-smile text-primary me-1.5"></i> Emojis
                </span>
                <button type="button" class="btn btn-sm text-white-50 p-0 text-decoration-none" onclick="toggleEmojiPicker()" title="Close drawer" aria-label="Close drawer">
                    <i class="fas fa-times fs-6"></i>
                </button>
            </div>

            <!-- Emojis View -->
            <div id="drawerMediaEmojis" class="d-flex flex-column flex-grow-1 overflow-hidden" style="flex: 1 1 0; min-height: 0;">
                <div class="p-2 border-bottom bg-dark flex-shrink-0">
                    <input type="text" id="emojiSearchInput" class="form-control form-control-sm bg-dark text-white border-secondary" placeholder="Search emojis... (e.g. heart, laugh, fire)" oninput="filterEmojis()" autocomplete="off" aria-label="Search emojis">
                </div>
                <div class="d-flex gap-1 p-2 border-bottom bg-dark overflow-x-auto emoji-category-tabs flex-shrink-0">
                    <button type="button" class="btn btn-sm btn-emoji-tab active" onclick="switchEmojiCategory('all', event)">All</button>
                    <button type="button" class="btn btn-sm btn-emoji-tab" onclick="switchEmojiCategory('smileys', event)">😀 Faces</button>
                    <button type="button" class="btn btn-sm btn-emoji-tab" onclick="switchEmojiCategory('gestures', event)">👍 Hands</button>
                    <button type="button" class="btn btn-sm btn-emoji-tab" onclick="switchEmojiCategory('hearts', event)">❤️ Hearts</button>
                    <button type="button" class="btn btn-sm btn-emoji-tab" onclick="switchEmojiCategory('animals', event)">🐶 Animals</button>
                    <button type="button" class="btn btn-sm btn-emoji-tab" onclick="switchEmojiCategory('food', event)">🍔 Food</button>
                    <button type="button" class="btn btn-sm btn-emoji-tab" onclick="switchEmojiCategory('travel', event)">✈️ Travel</button>
                    <button type="button" class="btn btn-sm btn-emoji-tab" onclick="switchEmojiCategory('objects', event)">🚀 Objects</button>
                    <button type="button" class="btn btn-sm btn-emoji-tab" onclick="switchEmojiCategory('symbols', event)">✨ Symbols</button>
                </div>
                <div class="emoji-grid p-2" id="emojiGrid"></div>
            </div>
        </div>

        <!-- CARD FOOTER (TELEGRAM INPUT BAR) -->
        <div class="card-footer py-2 px-2 px-sm-3 flex-shrink-0 position-relative telegram-footer">
            
            <!-- Top Row: Active Sender Segmented Switcher -->
            <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2 participant-switcher-bar">
                <div class="d-flex align-items-center gap-2 active-sender-wrap">
                    <div class="telegram-persona-capsule" role="group" aria-label="Sending persona switcher">
                        <input type="radio" class="btn-check" name="activePersona" id="persona1" value="{{ $name1 }}" checked onchange="updateActivePersona(this.value)">
                        <label class="persona-tab sender-label-blur text-truncate" for="persona1" id="radioLabel1">
                            <span class="persona-dot"></span>
                            <span>{{ $name1 }}</span>
                        </label>

                        <input type="radio" class="btn-check" name="activePersona" id="persona2" value="{{ $name2 }}" onchange="updateActivePersona(this.value)">
                        <label class="persona-tab sender-label-blur text-truncate" for="persona2" id="radioLabel2">
                            <span class="persona-dot"></span>
                            <span>{{ $name2 }}</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Reply Quote Banner -->
            <div id="replyBar" class="reply-banner d-none mb-2">
                <div class="reply-banner-inner">
                    <div class="reply-banner-content">
                        <i class="fas fa-reply reply-icon"></i>
                        <span class="reply-sender text-truncate" id="replySenderName">Participant</span>
                        <span class="reply-colon">:</span>
                        <span class="reply-preview-text text-truncate" id="replyPreviewText">...</span>
                    </div>
                    <button type="button" class="btn btn-reply-close" onclick="cancelReply()" title="Cancel reply" aria-label="Cancel reply">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>

            <!-- Editing Message Banner -->
            <div id="editBar" class="edit-banner d-none mb-2">
                <div class="edit-banner-inner">
                    <div class="edit-banner-content">
                        <i class="fas fa-pencil-alt edit-icon"></i>
                        <span class="edit-label">Editing message</span>
                        <span class="edit-hint text-truncate">(Press Esc or X to cancel)</span>
                    </div>
                    <button type="button" class="btn btn-edit-close" onclick="cancelEdit()" title="Cancel edit" aria-label="Cancel edit">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>

            <!-- Typing Indicator (Support) -->
            <div id="typingIndicator" class="typing-indicator d-none mb-1">
                <span class="typing-bubble">
                    <span class="loading-dots" role="status" style="width:44px"><span class="loading-dot"></span><span class="loading-dot"></span><span class="loading-dot"></span><span class="visually-hidden">Loading</span></span>
                </span>
                <span class="text-muted small ms-1" style="font-size: 0.72rem;">typing</span>
            </div>

            <!-- Input Row: [Emoji Icon] [Telegram Input Box] [Circular Send Button] -->
            <div id="attachmentChip" class="d-none mb-1 px-2 py-1 rounded small d-flex align-items-center gap-2" style="background:rgba(59,130,246,.15)"><i class="fas fa-paperclip"></i><span id="attachmentChipName" class="text-truncate"></span><button type="button" class="btn btn-sm p-0 ms-auto" onclick="clearAttachment()" aria-label="Remove attachment">&times;</button></div>
            <div class="chat-input-bar-wrap" onmouseenter="handleInputHover(true)" onmouseleave="handleInputHover(false)">
                <div class="chat-input-inner">
                    <input type="file" id="attachmentInput" class="d-none" accept="image/*,video/*,audio/*,.pdf,.txt,.doc,.docx,.xls,.xlsx,.zip" onchange="onAttachmentSelected(this)">
                    <button type="button" class="btn btn-emoji-trigger" onclick="document.getElementById('attachmentInput').click()" title="Attach media/file (max 8 MB)" aria-label="Attach file">
                        <i class="fas fa-paperclip"></i>
                    </button>
                    <!-- Emoji Button -->
                    <button type="button" class="btn btn-emoji-trigger" onclick="toggleEmojiPicker()" title="Browse emojis" aria-label="Browse emojis">
                        <i class="far fa-smile"></i>
                    </button>

                    <!-- Message Textarea Box -->
                    <div class="input-field-box position-relative">
                        <textarea 
                            id="messageInput" 
                            name="message"
                            class="form-control message-textarea" 
                            rows="1" 
                            placeholder="Write a message..."
                            aria-label="Write a message"
                            onkeydown="handleInputKey(event)"
                            oninput="handleMessageInput(this)"
                            onmouseenter="handleInputHover(true)"
                            onmouseleave="handleInputHover(false)"></textarea>
                    </div>

                    <!-- Single Send Action Button (Telegram Round Plane Button) -->
                    <button type="button" class="btn btn-send-main btn-send-disabled" onclick="sendMessage(activePersona)" id="btnMainSend" title="Send message" aria-label="Send message" disabled>
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </div>

        </div>

    </div>
</div>

<!-- ========================================== -->
<!-- CHAT SETTINGS & CUSTOMIZATION MODAL        -->
<!-- ========================================== -->
<div class="modal fade" id="chatSettingsModal" tabindex="-1" aria-labelledby="chatSettingsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg text-white" style="border-radius: 18px; background: #16181f; border: 1px solid #2a2e39 !important;">
            <div class="modal-header py-3 px-4" style="border-bottom: 1px solid #2a2e39;">
                <h5 class="modal-title fw-bold text-white d-flex align-items-center gap-2" id="chatSettingsModalLabel" style="font-size: 1.05rem;">
                    <i class="fas fa-sliders-h text-primary"></i> Work Notes Settings & Themes
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                
                <!-- Section 1: Themes Selection -->
                <div class="mb-4">
                    <label class="form-label fw-bold text-white small text-uppercase tracking-wider mb-2">
                        <i class="fas fa-palette me-1.5 text-info"></i> Color Theme
                    </label>
                    <div class="row g-2" id="themePickerGrid">
                        <div class="col-6">
                            <button type="button" class="btn w-100 theme-card active" onclick="selectChatTheme('midnight', this)">
                                <span class="theme-swatch" style="background: linear-gradient(135deg, #16181d, #2563eb);"></span>
                                <span class="theme-name">Midnight Dark</span>
                            </button>
                        </div>
                        <div class="col-6">
                            <button type="button" class="btn w-100 theme-card" onclick="selectChatTheme('ocean', this)">
                                <span class="theme-swatch" style="background: linear-gradient(135deg, #080e1a, #0284c7);"></span>
                                <span class="theme-name">Ocean Blue</span>
                            </button>
                        </div>
                        <div class="col-6">
                            <button type="button" class="btn w-100 theme-card" onclick="selectChatTheme('emerald', this)">
                                <span class="theme-swatch" style="background: linear-gradient(135deg, #022c22, #059669);"></span>
                                <span class="theme-name">Emerald Forest</span>
                            </button>
                        </div>
                        <div class="col-6">
                            <button type="button" class="btn w-100 theme-card" onclick="selectChatTheme('amethyst', this)">
                                <span class="theme-swatch" style="background: linear-gradient(135deg, #18082e, #7c3aed);"></span>
                                <span class="theme-name">Amethyst Violet</span>
                            </button>
                        </div>
                        <div class="col-12">
                            <button type="button" class="btn w-100 theme-card" onclick="selectChatTheme('white', this)">
                                <span class="theme-swatch" style="background: linear-gradient(135deg, #f8fafc, #e2e8f0); border: 1px solid #cbd5e1;"></span>
                                <span class="theme-name">Minimalist Light</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Section: Chat Options (moved from top bar) -->
                <div class="mb-4">
                    <label class="form-label fw-bold text-white small text-uppercase tracking-wider mb-2">
                        <i class="fas fa-cog me-1.5 text-info"></i> Log Options
                    </label>
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-dark border border-secondary border-opacity-25 text-start text-white" onclick="toggleChatTheme()">
                            <i class="fas fa-sun me-2 text-warning" id="themeIcon"></i><span id="themeBtnText">White BG</span>
                        </button>
                        <button type="button" class="btn btn-dark border border-secondary border-opacity-25 text-start text-white" onclick="togglePrivacyBlur()">
                            <i class="fas fa-eye-slash me-2" id="blurIcon"></i><span id="blurBtnText">Blur</span><span class="text-white-50 small"> — Privacy Blur</span>
                        </button>
                        <button type="button" class="btn btn-dark border border-secondary border-opacity-25 text-start text-white" onclick="toggleSound()">
                            <i class="fas fa-volume-up me-2" id="soundIcon"></i><span id="settingsSoundText">Notification Sound: On</span>
                        </button>
                        <button type="button" class="btn btn-dark border border-secondary border-opacity-25 text-start text-white" onclick="toggleBrowserNotifications()">
                            <i class="fas fa-bell me-2" id="browserNotifIcon"></i><span id="browserNotifText">Browser Notifications: Off</span>
                        </button>
                        <div class="d-flex align-items-center justify-content-between p-2 rounded bg-dark border border-secondary border-opacity-25">
                            <span class="text-white small"><i class="fas fa-text-height me-2"></i>Font Size</span>
                            <div class="btn-group btn-group-sm" role="group" aria-label="Font size">
                                <button type="button" class="btn btn-outline-light font-size-btn" data-font-size="s" onclick="setFontSize('s')">S</button>
                                <button type="button" class="btn btn-outline-light font-size-btn" data-font-size="m" onclick="setFontSize('m')">M</button>
                                <button type="button" class="btn btn-outline-light font-size-btn" data-font-size="l" onclick="setFontSize('l')">L</button>
                                <button type="button" class="btn btn-outline-light font-size-btn" data-font-size="xl" onclick="setFontSize('xl')">XL</button>
                            </div>
                        </div>
                        <button type="button" class="btn btn-dark border border-danger border-opacity-50 text-start text-danger" onclick="confirmClearChat()">
                            <i class="fas fa-trash-alt me-2"></i>Clear Work Notes
                        </button>
                    </div>
                </div>

                <!-- Section 2: Privacy Preferences -->
                <div class="mb-4 pt-3 border-top" style="border-color: #2a2e39 !important;">
                    <label class="form-label fw-bold text-white small text-uppercase tracking-wider mb-2">
                        <i class="fas fa-shield-alt me-1.5 text-warning"></i> Privacy & Presence
                    </label>
                    <div class="d-flex align-items-center justify-content-between p-2.5 rounded mb-2 bg-dark border border-secondary border-opacity-25">
                        <div>
                            <div class="fw-semibold text-white small">Active Status</div>
                            <div class="text-white-50" style="font-size: 0.72rem;">Show when you are active / online to other participant</div>
                        </div>
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" id="toggleActiveStatus" checked onchange="toggleActiveStatusSetting(this.checked)">
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between p-2.5 rounded bg-dark border border-secondary border-opacity-25">
                        <div>
                            <div class="fw-semibold text-white small">Read Receipts</div>
                            <div class="text-white-50" style="font-size: 0.72rem;">Display double checkmarks when messages are seen</div>
                        </div>
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" id="toggleReadReceipts" checked onchange="toggleReadReceiptsSetting(this.checked)">
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between p-2.5 rounded mt-2 bg-dark border border-secondary border-opacity-25">
                        <div>
                            <div class="fw-semibold text-white small">Auto-Delete (24 Hours)</div>
                            <div class="text-white-50" style="font-size: 0.72rem;">Messages and attachments older than 24 hours are deleted automatically</div>
                        </div>
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" id="toggleAutoDelete" {{ ($autoDelete24h ?? true) ? 'checked' : '' }} onchange="toggleAutoDeleteSetting(this.checked)">
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between p-2.5 rounded mt-2 bg-dark border border-secondary border-opacity-25">
                        <div>
                            <div class="fw-semibold text-white small">Auto-Delete Seen (1 Hour)</div>
                            <div class="text-white-50" style="font-size: 0.72rem;">Each message and attachment is deleted 1 hour after it is seen</div>
                        </div>
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" id="toggleAutoDeleteSeen" {{ ($autoDeleteSeen1h ?? true) ? 'checked' : '' }} onchange="toggleAutoDeleteSeenSetting(this.checked)">
                        </div>
                    </div>
                </div>

                <!-- Section 3: Participant Nicknames -->
                <div class="pt-3 border-top" style="border-color: #2a2e39 !important;">
                    <label class="form-label fw-bold text-white small text-uppercase tracking-wider mb-2">
                        <i class="fas fa-user-edit me-1.5 text-primary"></i> Participant Nicknames
                    </label>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label for="inputName1" class="form-label text-white-50 small mb-1">Participant 1</label>
                            <input type="text" class="form-control form-control-sm bg-dark text-white border-secondary border-opacity-50" id="inputName1" value="{{ $name1 }}" placeholder="e.g. User 1" maxlength="50" required>
                        </div>
                        <div class="col-6">
                            <label for="inputName2" class="form-label text-white-50 small mb-1">Participant 2</label>
                            <input type="text" class="form-control form-control-sm bg-dark text-white border-secondary border-opacity-50" id="inputName2" value="{{ $name2 }}" placeholder="e.g. User 2" maxlength="50" required>
                        </div>
                    </div>
                    <div id="namesAlert" class="alert alert-danger py-2 px-3 small d-none mb-0"></div>
                </div>

            </div>
            <div class="modal-footer py-2 px-4" style="border-top: 1px solid #2a2e39;">
                <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary btn-sm rounded-pill fw-bold px-4" onclick="saveParticipantNames()"><i class="fas fa-save me-1"></i> Save Settings</button>
            </div>
        </div>
    </div>
</div>
<!-- Backward compatibility alias for modal ID -->
<div id="editNamesModal" class="d-none"></div>
@endif

<!-- STYLES -->
<style>
#chatMainCard.d-none,#notesPanel.d-none{display:none !important}
.wn-notes-card{height:100%;flex:1 1 0;min-height:0;display:flex;flex-direction:column;background:#121624;color:#f8fafc;border-radius:12px;overflow:hidden}
.wn-notes-card .form-control{background:#1a2035;color:#f8fafc;border-color:#2a3454}
.wn-notes-card .form-control::placeholder{color:#94a3b8}
.wn-notes-body{overflow-y:auto;flex:1}
.wn-note{border:1px solid rgba(128,128,128,.35);border-radius:12px;padding:12px;margin-bottom:10px}
.wn-note-title{font-weight:700;word-break:break-word}
.wn-note-body{white-space:pre-wrap;word-break:break-word;opacity:.9}
.wn-note-meta{font-size:.72rem;opacity:.65}
/* ========================================================= */
/* HIDE BREADCRUMB & FOOTER (MATCHING REFERENCE ON ALL DEVICES) */
/* ========================================================= */
.page-header {
    display: none !important;
}
footer,
.footer,
.main-panel .footer {
    display: none !important;
}

/* ========================================================= */
/* VIEWPORT LOCK: ZERO OUTER SCROLL ACROSS ALL DEVICES       */
/* ONLY THE MESSAGES STREAM (#chatContainer) SCROLLS         */
/* ========================================================= */
html, body {
    overflow: hidden !important;
    height: 100% !important;
    height: 100dvh !important;
    max-height: 100% !important;
    max-height: 100dvh !important;
    margin: 0 !important;
    padding: 0 !important;
}

.wrapper {
    height: 100% !important;
    height: 100dvh !important;
    max-height: 100dvh !important;
    overflow: hidden !important;
}

.main-panel {
    overflow: hidden !important;
    height: 100% !important;
    height: 100dvh !important;
    max-height: 100% !important;
    max-height: 100dvh !important;
    display: flex !important;
    flex-direction: column !important;
}

/* Desktop sizing: header is 65px */
.main-panel > .container {
    margin-top: 65px !important;
    margin-bottom: 0 !important;
    padding: 0 !important;
    height: calc(100vh - 65px) !important;
    height: calc(100dvh - 65px) !important;
    max-height: calc(100vh - 65px) !important;
    max-height: calc(100dvh - 65px) !important;
    overflow: hidden !important;
    display: flex !important;
    flex-direction: column !important;
    flex: 1 1 auto !important;
    min-height: 0 !important;
}

.main-panel .page-inner {
    padding: 10px 16px 12px 16px !important;
    height: 100% !important;
    max-height: 100% !important;
    min-height: 0 !important;
    overflow: hidden !important;
    display: flex !important;
    flex-direction: column !important;
    flex: 1 1 auto !important;
    box-sizing: border-box !important;
}

.chat-page-wrapper {
    width: 100% !important;
    height: 100% !important;
    max-height: 100% !important;
    min-height: 0 !important;
    display: flex !important;
    flex-direction: column !important;
    flex: 1 1 auto !important;
    margin: 0 !important;
    padding: 0 !important;
    overflow: hidden !important;
}

/* Mobile & Tablet sizing: fixed header is 56px */
@media (max-width: 991.98px) {
    .main-panel > .container {
        margin-top: 56px !important;
        margin-bottom: 0 !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        padding: 0 !important;
        max-width: 100% !important;
        width: 100% !important;
        height: calc(100% - 56px) !important;
        height: calc(100dvh - 56px) !important;
        max-height: calc(100% - 56px) !important;
        max-height: calc(100dvh - 56px) !important;
    }
}

@media (max-width: 767.98px) {
    .main-panel > .container {
        padding: 0 !important;
        margin-top: 56px !important;
        margin-bottom: 0 !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        max-width: 100% !important;
        width: 100% !important;
    }
    .main-panel .page-inner {
        padding: 0 !important;
        margin: 0 !important;
    }
}

/* ========================================================= */
/* BLACK THEME: MAIN CARD & HEADER (MATCHING REFERENCE)      */
/* ========================================================= */

.chat-main-card {
    --chat-bg: #121624;
    --chat-surface: #1a2035;
    --chat-surface-2: #202940;
    --chat-border: #2a3454;
    --chat-text: #f8fafc;
    --chat-text-muted: #94a3b8;
    --bubble-own: linear-gradient(135deg, #1572e8, #1c7ffc);
    --bubble-own-text: #ffffff;
    --bubble-other: #202940;
    --bubble-other-text: #f4f6f9;
    --bubble-other-border: #2a3454;
    --accent: #1572e8;
    --reply-bg: #1b2540;
    --reply-text: #e6ecff;
    --reply-border: rgba(96, 165, 250, 0.35);
    --reply-accent: #60a5fa;
    --edit-bg: #2d2415;
    --edit-text: #fef3c7;
    --edit-border: rgba(245, 158, 11, 0.4);
    --edit-accent: #f59e0b;
    --reaction-bg: rgba(15, 23, 42, 0.85);
    --reaction-border: rgba(71, 85, 105, 0.6);
    --reaction-text: #f1f5f9;
    --scrollbar-thumb: #2a3454;
    height: 100% !important;
    max-height: 100% !important;
    min-height: 0 !important;
    flex: 1 1 0 !important;
    display: flex !important;
    flex-direction: column !important;
    border-radius: 12px !important;
    overflow: hidden !important;
    margin-bottom: 0 !important;
    background: var(--chat-bg) !important;
    border: 1px solid var(--chat-border) !important;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5) !important;
}
.chat-main-card .card-header,
.chat-main-card .card-footer,
.chat-main-card .telegram-header,
.chat-main-card .telegram-footer {
    border-color: var(--chat-border) !important;
}
@media (max-width: 767.98px) {
    .chat-main-card {
        border-radius: 0 !important;
        border: none !important;
        box-shadow: none !important;
    }
}

.telegram-header {
    margin-top: 0 !important;
    background: var(--chat-surface, #1a2035) !important;
    border-bottom: 1px solid var(--chat-border, #2a3454) !important;
    min-height: 56px !important;
    height: 56px !important;
    display: flex !important;
    align-items: center !important;
    flex-shrink: 0 !important;
    backdrop-filter: blur(8px);
    border-radius: 12px 12px 0 0 !important;
    overflow: visible !important;
    position: relative !important;
    z-index: 20 !important;
}

.card-header.telegram-header {
    overflow: visible !important;
    position: relative !important;
    z-index: 20 !important;
}

.mobile-header-dropdown {
    display: none;
    position: absolute !important;
    top: calc(100% + 6px) !important;
    right: 0 !important;
    left: auto !important;
    min-width: 220px !important;
    max-width: calc(100vw - 20px) !important;
    z-index: 99999 !important;
    border-radius: 12px !important;
    box-shadow: 0 12px 36px rgba(0, 0, 0, 0.7) !important;
    background: #1a2035 !important;
    border: 1px solid rgba(255, 255, 255, 0.15) !important;
    padding: 6px 0 !important;
    margin: 0 !important;
}

.mobile-header-dropdown.show {
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
}

.mobile-header-dropdown .dropdown-item {
    color: #f8fafc !important;
    display: flex !important;
    align-items: center !important;
    padding: 10px 16px !important;
    font-size: 0.9rem !important;
    transition: background 0.15s ease !important;
}

.mobile-header-dropdown .dropdown-item:hover,
.mobile-header-dropdown .dropdown-item:active {
    background: rgba(255, 255, 255, 0.08) !important;
    color: #ffffff !important;
}

.chat-main-card.chat-theme-white .mobile-header-dropdown {
    background: #ffffff !important;
    border-color: #e2e8f0 !important;
    box-shadow: 0 12px 36px rgba(0, 0, 0, 0.15) !important;
}

.chat-main-card.chat-theme-white .mobile-header-dropdown .dropdown-item {
    color: #1e293b !important;
}

.chat-main-card.chat-theme-white .mobile-header-dropdown .dropdown-item:hover,
.chat-main-card.chat-theme-white .mobile-header-dropdown .dropdown-item:active {
    background: #f1f5f9 !important;
    color: #0f172a !important;
}
.telegram-header-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: linear-gradient(135deg, #1572e8, #1c7ffc);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    font-size: 0.95rem;
    box-shadow: 0 2px 6px rgba(21, 114, 232, 0.35);
}

/* Online Pulse Animation */
.online-pulse-wrap {
    position: relative;
    display: inline-flex;
    width: 8px;
    height: 8px;
    vertical-align: middle;
}
.online-pulse-ring {
    position: absolute;
    inset: 0;
    border-radius: 9999px;
    background-color: #34d399;
    opacity: 0.75;
    animation: pingAnim 1.6s cubic-bezier(0, 0, 0.2, 1) infinite;
}
.online-pulse-dot {
    position: relative;
    display: inline-flex;
    width: 8px;
    height: 8px;
    border-radius: 9999px;
    background-color: #10b981;
}
@keyframes pingAnim {
    75%, 100% {
        transform: scale(2.2);
        opacity: 0;
    }
}

/* Touch Target Header Buttons */
.btn-telegram-header {
    background: rgba(255, 255, 255, 0.08) !important;
    border: 1px solid rgba(255, 255, 255, 0.12) !important;
    color: #ffffff !important;
    font-size: 0.8rem !important;
    padding: 0 12px !important;
    height: 40px !important;
    min-width: 40px !important;
    border-radius: 10px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    transition: all 0.18s ease;
}
.btn-telegram-header:hover {
    background: #1572e8 !important;
    border-color: #1572e8 !important;
    color: #ffffff !important;
    transform: translateY(-1px);
}
.btn-chat-dark-blue {
    background: #1572e8 !important;
    border-color: #1572e8 !important;
    color: #ffffff !important;
    font-weight: 700 !important;
    padding: 8px 16px !important;
}
.btn-chat-dark-blue i, .btn-chat-dark-blue span {
    color: #ffffff !important;
}
.btn-chat-dark-blue:hover, .btn-chat-dark-blue:focus {
    background: #1572e8 !important;
    border-color: #1572e8 !important;
    color: #ffffff !important;
    font-weight: 700 !important;
    padding: 8px 16px !important;
}

/* ========================================================= */
/* KAIADMIN DASHBOARD MESSAGES STREAM                        */
/* ========================================================= */
.chat-messages-container {
    background: var(--chat-bg, #121624) !important;
    overflow-y: auto !important;
    position: relative;
    flex: 1 1 auto !important;
    min-height: 0 !important;
    padding: 12px !important;
}
@media (min-width: 768px) {
    .chat-messages-container {
        padding: 16px 20px !important;
    }
}
.chat-messages-container::-webkit-scrollbar {
    width: 5px;
}
.chat-messages-container::-webkit-scrollbar-track {
    background: transparent;
}
.chat-messages-container::-webkit-scrollbar-thumb {
    background: var(--scrollbar-thumb, #2a3454);
    border-radius: 9999px;
}
.chat-messages-container::-webkit-scrollbar-thumb:hover {
    background: var(--accent, #1572e8);
}

#messagesStream {
    display: flex;
    flex-direction: column;
    gap: 4px;
    width: 100%;
}

/* ========================================================= */
/* EMPTY STATE WITH GLOWING CHAT ICON                        */
/* ========================================================= */
.empty-chat-icon-wrap {
    display: flex;
    align-items: center;
    justify-content: center;
}
.empty-chat-circle {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(21, 114, 232, 0.25) 0%, rgba(26, 32, 53, 0.85) 100%);
    border: 1px solid rgba(21, 114, 232, 0.35);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.7rem;
    color: #48abf7;
    box-shadow: 0 0 20px rgba(21, 114, 232, 0.25);
}

/* ========================================================= */
/* DAY-WISE DATE SEPARATORS & UNREAD MARKER                  */
/* ========================================================= */
.date-divider {
    text-align: center;
    position: sticky;
    top: 8px;
    z-index: 10;
    margin: 12px 0;
    pointer-events: none;
    width: 100%;
}
.date-divider span {
    background: var(--chat-surface-2, rgba(32, 41, 64, 0.95)) !important;
    color: var(--chat-text-muted, #94a3b8) !important;
    border: 1px solid var(--chat-border, #2a3454) !important;
    font-size: 11px !important;
    font-weight: 600 !important;
    letter-spacing: 0.3px;
    padding: 3px 14px !important;
    border-radius: 9999px !important;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25) !important;
    backdrop-filter: blur(8px);
    display: inline-block;
}
.chat-main-card.chat-theme-white .date-divider span {
    background: #ffffff !important;
    color: #64748b !important;
    border: 1px solid #e2e8f0 !important;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08) !important;
}

.unread-messages-divider {
    text-align: center;
    margin: 14px 0;
    position: relative;
    z-index: 5;
    pointer-events: none;
}
.unread-messages-divider span {
    background: rgba(21, 114, 232, 0.16) !important;
    color: #48abf7 !important;
    border: 1px solid rgba(21, 114, 232, 0.45) !important;
    font-size: 11px !important;
    font-weight: 700 !important;
    letter-spacing: 0.3px;
    padding: 4px 14px !important;
    border-radius: 9999px !important;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25) !important;
    display: inline-block;
}

/* ========================================================= */
/* ASYMMETRIC BUBBLES WITH CONSECUTIVE GROUPING              */
/* ========================================================= */
.message-row {
    display: flex;
    width: 100%;
    margin-bottom: 2px;
    animation: bubbleEnter 0.16s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
}
@keyframes bubbleEnter {
    from { opacity: 0; transform: translateY(6px); }
    to { opacity: 1; transform: translateY(0); }
}

/* OUTGOING (SENT) - SENDER 1: VIBRANT GRADIENT BLUE */
.message-row.sender-1-row {
    justify-content: flex-end !important;
}
.message-row.sender-1-row .message-wrapper {
    display: flex;
    flex-direction: row-reverse;
    align-items: flex-end;
    gap: 8px;
    max-width: 80%;
}
.message-row.sender-1-row .message-bubble {
    background: linear-gradient(135deg, #1572e8, #1c7ffc) !important;
    color: #ffffff !important;
    padding: 9px 14px !important;
    box-shadow: 0 2px 8px rgba(21, 114, 232, 0.3) !important;
    border: none !important;
    position: relative;
}

/* Grouping radii: small corner on sender side */
.message-row.sender-1-row.group-single .message-bubble {
    border-radius: 18px 18px 4px 18px !important;
}
.message-row.sender-1-row.group-first .message-bubble {
    border-radius: 18px 18px 6px 18px !important;
    margin-bottom: 2px;
}
.message-row.sender-1-row.group-middle .message-bubble {
    border-radius: 18px 6px 6px 18px !important;
    margin-bottom: 2px;
}
.message-row.sender-1-row.group-last .message-bubble {
    border-radius: 18px 6px 4px 18px !important;
}

.message-row.sender-1-row .bubble-sender-name {
    color: #dbeafe !important;
    font-size: 0.72rem !important;
    font-weight: 700;
    margin-bottom: 2px;
}
.message-row.sender-1-row .bubble-meta {
    justify-content: flex-end;
    color: rgba(255, 255, 255, 0.75) !important;
    font-size: 11px !important;
    font-weight: 500;
}
.avatar-sender-1 {
    background: linear-gradient(135deg, #1572e8, #1c7ffc) !important;
    color: #ffffff !important;
}

/* INCOMING (RECEIVED) - SENDER 2: KAIADMIN NAVY CARD #202940 */
.message-row.sender-2-row {
    justify-content: flex-start !important;
}
.message-row.sender-2-row .message-wrapper {
    display: flex;
    flex-direction: row;
    align-items: flex-end;
    gap: 8px;
    max-width: 80%;
}
.message-row.sender-2-row .message-bubble {
    background: #202940 !important;
    color: #f4f6f9 !important;
    border: 1px solid #2a3454 !important;
    padding: 9px 14px !important;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25) !important;
    position: relative;
}

/* Grouping radii: small corner on receiver side */
.message-row.sender-2-row.group-single .message-bubble {
    border-radius: 18px 18px 18px 4px !important;
}
.message-row.sender-2-row.group-first .message-bubble {
    border-radius: 18px 18px 18px 6px !important;
    margin-bottom: 2px;
}
.message-row.sender-2-row.group-middle .message-bubble {
    border-radius: 6px 18px 18px 6px !important;
    margin-bottom: 2px;
}
.message-row.sender-2-row.group-last .message-bubble {
    border-radius: 6px 18px 18px 4px !important;
}

.message-row.sender-2-row .bubble-sender-name {
    color: #48abf7 !important;
    font-size: 0.72rem !important;
    font-weight: 700;
    margin-bottom: 2px;
}
.message-row.sender-2-row .bubble-meta {
    justify-content: flex-start;
    color: #8d9498 !important;
    font-size: 11px !important;
    font-weight: 500;
}
.avatar-sender-2 {
    background: #202940 !important;
    border: 1px solid #2a3454 !important;
    color: #ffffff !important;
    font-weight: 700 !important;
}

/* AVATAR STYLES & CONSECUTIVE HIDING */
.bubble-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.78rem;
    font-weight: 700;
    flex-shrink: 0;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.25);
    transition: opacity 0.15s ease;
}
.bubble-avatar.avatar-hidden {
    visibility: hidden !important;
    pointer-events: none !important;
}

/* TIMESTAMPS & READ RECEIPT COLORS */
.bubble-meta {
    display: flex;
    align-items: center;
    gap: 4px;
    margin-top: 4px;
}
.delivery-icon {
    font-size: 10px !important;
}
.delivery-read {
    color: #67e8f9 !important; /* cyan-300 / high contrast */
}
.delivery-delivered {
    color: rgba(255, 255, 255, 0.75) !important;
}
.delivery-sent {
    color: rgba(255, 255, 255, 0.45) !important;
}

/* QUICK MESSAGE ACTIONS (BESIDE BUBBLE, INSTAGRAM DM STYLE) */
.bubble-actions-row {
    display: inline-flex;
    align-items: center;
    position: relative;
    max-width: 100%;
}
.bubble-actions-row.flex-row-reverse {
    flex-direction: row-reverse;
}
.bubble-quick-actions {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 0 6px;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.15s ease;
    flex-shrink: 0;
}
.bubble-actions-row:hover .bubble-quick-actions,
.bubble-actions-row.group:hover .bubble-quick-actions {
    opacity: 1 !important;
    pointer-events: auto !important;
}
.btn-bubble-action {
    background: rgba(30, 41, 59, 0.7);
    border: 1px solid rgba(255, 255, 255, 0.12);
    color: #cbd5e1;
    width: 26px;
    height: 26px;
    border-radius: 9999px;
    font-size: 11px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.15s ease;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
}
.btn-bubble-action:hover {
    color: #ffffff;
    background: rgba(15, 23, 42, 0.95);
    border-color: rgba(255, 255, 255, 0.25);
    transform: scale(1.08);
}
.btn-bubble-action i {
    pointer-events: none;
}

/* INPUT FIELD CONTAINER */
.input-field-box {
    position: relative;
    flex: 1 1 auto;
    min-width: 0;
    width: 100%;
}

/* ========================================================= */
/* DARK INPUT BAR & SEGMENTED SWITCHER                       */
/* ========================================================= */
.telegram-footer {
    background: #1a2035 !important;
    border-top: 1px solid #2a3454 !important;
    padding-bottom: max(12px, env(safe-area-inset-bottom, 12px)) !important;
}

.participant-switcher-bar {
    width: 100%;
}
.telegram-persona-capsule {
    display: inline-flex;
    background: var(--chat-surface-2, #121624);
    padding: 3px;
    border-radius: 12px;
    border: 1px solid var(--chat-border, #2a3454);
    gap: 3px;
}
.telegram-persona-capsule .persona-tab {
    padding: 5px 14px;
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--chat-text-muted, #94a3b8);
    border-radius: 9px;
    cursor: pointer;
    transition: all 0.15s ease;
    user-select: none;
    margin-bottom: 0;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.telegram-persona-capsule .persona-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--chat-text-muted, #64748b);
    display: inline-block;
    transition: all 0.15s ease;
}
.telegram-persona-capsule input[type="radio"]:checked + .persona-tab {
    background: var(--bubble-own, linear-gradient(135deg, #1572e8, #1c7ffc)) !important;
    color: #ffffff !important;
    box-shadow: 0 2px 6px rgba(21, 114, 232, 0.4);
    font-weight: 700;
}
.telegram-persona-capsule input[type="radio"]:checked + .persona-tab .persona-dot {
    background: #ffffff;
    box-shadow: 0 0 6px rgba(255, 255, 255, 0.8);
}
.chat-main-card.chat-theme-white .telegram-persona-capsule {
    background: #e2e8f0 !important;
    border-color: #cbd5e1 !important;
}
.chat-main-card.chat-theme-white .telegram-persona-capsule .persona-tab {
    color: #475569 !important;
}
.chat-main-card.chat-theme-white .telegram-persona-capsule input[type="radio"]:checked + .persona-tab {
    background: linear-gradient(135deg, #2563eb, #3b82f6) !important;
    color: #ffffff !important;
}

.chat-input-bar-wrap {
    width: 100%;
    display: block;
}
.chat-input-inner {
    display: flex;
    align-items: flex-end;
    gap: 8px;
    width: 100%;
}
.btn-emoji-trigger {
    width: 44px !important;
    height: 44px !important;
    min-width: 44px !important;
    min-height: 44px !important;
    border-radius: 50% !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-shrink: 0 !important;
    padding: 0 !important;
    color: var(--chat-text-muted, #8d9498) !important;
    border: 1.5px solid var(--chat-border, #2e3856) !important;
    background: var(--chat-surface-2, #202940) !important;
    transition: all 0.15s ease;
}
.btn-emoji-trigger:hover {
    color: var(--accent, #1572e8) !important;
    border-color: var(--accent, #1572e8) !important;
    background: #25304c !important;
    transform: scale(1.04);
}
.input-field-box {
    flex: 1 1 auto;
    min-width: 0;
    width: 100%;
}
.message-textarea {
    width: 100% !important;
    min-height: 44px !important;
    height: 44px;
    max-height: 120px !important;
    border-radius: 22px !important;
    border: 1.5px solid var(--chat-border, #2e3856) !important;
    background: var(--chat-surface-2, #202940) !important;
    padding: 10px 42px 10px 16px !important;
    margin: 0 !important;
    font-size: 16px !important;
    line-height: 22px !important;
    color: var(--chat-text, #ffffff) !important;
    resize: none !important;
    outline: none !important;
    box-shadow: none !important;
    box-sizing: border-box !important;
    overflow-y: hidden;
    transition: border-color 0.18s ease, background-color 0.18s ease;
}
.message-textarea::placeholder {
    color: var(--chat-text-muted, #8d9498) !important;
    opacity: 1 !important;
    font-size: 16px !important;
    line-height: 22px !important;
}
.message-textarea:focus {
    border-color: var(--accent, #1572e8) !important;
    box-shadow: 0 0 0 3px rgba(21, 114, 232, 0.25) !important;
    background: var(--chat-surface, #1a2035) !important;
}
/* Native textarea scrollbar spinner removal */
.message-textarea::-webkit-scrollbar {
    width: 4px;
}
.message-textarea::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.2);
    border-radius: 4px;
}

/* CIRCULAR GRADIENT SEND BUTTON WITH DISABLED STATE */
.btn-send-main {
    width: 44px !important;
    height: 44px !important;
    border-radius: 50% !important;
    background: linear-gradient(135deg, #1572e8, #1c7ffc) !important;
    color: #ffffff !important;
    padding: 0 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    box-shadow: 0 2px 8px rgba(21, 114, 232, 0.4) !important;
    flex-shrink: 0;
    border: none !important;
    font-size: 1rem !important;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
}
.btn-send-main.btn-send-disabled,
.btn-send-main:disabled {
    opacity: 0.4 !important;
    cursor: not-allowed !important;
    transform: scale(0.92) !important;
    box-shadow: none !important;
}
.btn-send-main:not(:disabled):hover {
    transform: scale(1.08) !important;
    box-shadow: 0 4px 14px rgba(37, 99, 235, 0.55) !important;
}
.btn-send-main:not(:disabled):active {
    transform: scale(0.95) !important;
}

/* TYPING INDICATOR */
.typing-indicator {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 2px 8px;
}
.typing-bubble {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    background: #1e293b;
    border: 1px solid #334155;
    padding: 4px 8px;
    border-radius: 12px;
}
/* Loading Dots (adapted from React Dots component) */
.loading-dots {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 12%;
    color: #3b82f6;
    --duration: 1.4s;
    --delay: 0.2s;
}
.loading-dot {
    aspect-ratio: 1;
    flex-grow: 1;
    border-radius: 9999px;
    background: currentColor;
    animation: loadingDotsBlink var(--duration) infinite both;
}
.loading-dot:nth-child(2) { animation-delay: calc(var(--delay) * 1); }
.loading-dot:nth-child(3) { animation-delay: calc(var(--delay) * 2); }
@keyframes loadingDotsBlink {
    0%, 100% { opacity: 0.2; }
    20% { opacity: 1; }
}
@media (prefers-reduced-motion: reduce) {
    .loading-dot { animation: none; opacity: 0.6; }
}

/* ========================================================= */
/* DEEP PRIVACY BLUR: OBSCURE CHAT IDENTITY & CONTENT       */
/* ========================================================= */
/* Heavy overall blur: masks avatars, header buttons, badge, banners, and empty chat */
.privacy-blur-active .bubble-avatar,
.privacy-blur-active .bubble-reactions,
.privacy-blur-active .bubble-meta,
.privacy-blur-active .bubble-reply-preview,
.privacy-blur-active .date-divider span,
.privacy-blur-active .unread-messages-divider span,
.privacy-blur-active .telegram-header-avatar,
.privacy-blur-active .telegram-header h4,
.privacy-blur-active #presenceStatusText,
.privacy-blur-active #presencePulse,
.privacy-blur-active #blurBadge,
.privacy-blur-active .btn-telegram-header,
.privacy-blur-active #pinnedMessageBanner,
.privacy-blur-active .telegram-persona-capsule,
.privacy-blur-active #replyBar,
.privacy-blur-active #editBar,
.privacy-blur-active #emptyChat {
    filter: blur(22px) !important;
    opacity: 0.12 !important;
    user-select: none !important;
    pointer-events: auto;
    transition: filter 0.22s ease, opacity 0.22s ease;
}

/* BUG 1 & 2: Message bubble blur (6px) and immediate re-blur on mouse leave */
.privacy-blur-active .message-bubble {
    filter: blur(12px) !important;
    opacity: 0.3 !important;
    user-select: none !important;
    pointer-events: auto;
    transition: filter 0.12s ease, opacity 0.12s ease;
}

/* Actions beside the bubble are NEVER blurred */
.privacy-blur-active .bubble-quick-actions,
.privacy-blur-active .btn-bubble-action {
    filter: none !important;
    user-select: auto !important;
}

/* Individual bubble peek on direct hover or when hovering actions row */
.privacy-blur-active .message-bubble:hover,
.privacy-blur-active .bubble-actions-row:hover .message-bubble {
    filter: blur(0px) !important;
    opacity: 1 !important;
    user-select: text !important;
}

.privacy-blur-active .message-bubble:hover .message-text,
.privacy-blur-active .message-bubble:hover .bubble-sender-name,
.privacy-blur-active .message-bubble:hover .bubble-meta,
.privacy-blur-active .message-bubble:hover .bubble-reactions,
.privacy-blur-active .message-bubble:hover .bubble-reply-preview,
.privacy-blur-active .bubble-actions-row:hover .message-text,
.privacy-blur-active .bubble-actions-row:hover .bubble-sender-name,
.privacy-blur-active .bubble-actions-row:hover .bubble-meta,
.privacy-blur-active .bubble-actions-row:hover .bubble-reactions,
.privacy-blur-active .bubble-actions-row:hover .bubble-reply-preview {
    filter: blur(0px) !important;
    opacity: 1 !important;
}

/* Blur ON: entire input area blurred - A/B switcher, attachment/emoji/send icons, composer */
.privacy-blur-active .participant-switcher-bar,
.privacy-blur-active #attachmentChip,
.privacy-blur-active #typingIndicator,
.privacy-blur-active .chat-input-bar-wrap {
    filter: blur(14px) !important;
    opacity: 0.35 !important;
    user-select: none !important;
    transition: filter 0.15s ease, opacity 0.15s ease;
}
.privacy-blur-active .message-textarea {
    filter: blur(10px) !important;
    opacity: 0.4 !important;
}

/* Hovering the input area peeks (unblurs) so user can type/read; leaving re-blurs */
.privacy-blur-active .participant-switcher-bar:hover,
.privacy-blur-active #attachmentChip:hover,
.privacy-blur-active .chat-input-bar-wrap:hover,
.privacy-blur-active .chat-input-bar-wrap.input-hovered,
.privacy-blur-active .chat-input-bar-wrap:hover .message-textarea,
.privacy-blur-active .chat-input-bar-wrap.input-hovered .message-textarea,
.privacy-blur-active .message-textarea:hover {
    filter: blur(0px) !important;
    filter: none !important;
    -webkit-filter: none !important;
    opacity: 1 !important;
}

/* Input icons/buttons blur with the composer (container filter above covers them) */

/* Placeholder is ALWAYS crisp, unblurred, and visible when input is empty (Telegram & Instagram style) */
.message-textarea::placeholder {
    color: var(--chat-text-muted, #94a3b8) !important;
    opacity: 1 !important;
    -webkit-text-fill-color: var(--chat-text-muted, #94a3b8) !important;
    font-size: 15px !important;
    line-height: 22px !important;
}

.chat-main-card.chat-theme-white .message-textarea::placeholder {
    color: #64748b !important;
    opacity: 1 !important;
    -webkit-text-fill-color: #64748b !important;
    filter: none !important;
}

/* Desktop: Header elements unblur on hover */
.privacy-blur-active .btn-telegram-header:hover,
.privacy-blur-active #blurBadge:hover,
.privacy-blur-active .telegram-header h4:hover,
.privacy-blur-active #presenceStatusText:hover,
.privacy-blur-active #presencePulse:hover,
.privacy-blur-active .telegram-header .text-truncate:hover h4,
.privacy-blur-active .telegram-header .text-truncate:hover #presenceStatusText,
.privacy-blur-active .telegram-header .text-truncate:hover #presencePulse,
.privacy-blur-active .telegram-persona-capsule:hover,
.privacy-blur-active #pinnedMessageBanner:hover {
    filter: blur(0px) !important;
    opacity: 1 !important;
}

/* ========================================================= */
/* PREMIUM SECURITY PIN LOCK SCREEN                          */
/* ========================================================= */
.pin-screen-container {
    width: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px 12px;
    margin: auto 0;
}

.pin-card {
    width: 100%;
    max-width: 380px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 24px;
    box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.08), 0 20px 48px -12px rgba(15, 23, 42, 0.12);
    padding: 32px 28px 28px 28px;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.pin-badge {
    width: 58px;
    height: 58px;
    border-radius: 50%;
    background: linear-gradient(135deg, rgba(51, 144, 236, 0.12) 0%, rgba(51, 144, 236, 0.24) 100%);
    border: 1.5px solid rgba(51, 144, 236, 0.3);
    color: #3390ec;
    font-size: 1.35rem;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 18px;
    box-shadow: 0 4px 12px rgba(51, 144, 236, 0.15);
}

.pin-badge-setup {
    background: linear-gradient(135deg, rgba(16, 185, 129, 0.12) 0%, rgba(16, 185, 129, 0.24) 100%);
    border-color: rgba(16, 185, 129, 0.3);
    color: #10b981;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.15);
}

.pin-title {
    font-size: 1.3rem;
    font-weight: 700;
    color: #0f172a;
    letter-spacing: -0.02em;
    margin-bottom: 6px;
    line-height: 1.3;
}

.pin-subtitle {
    font-size: 0.86rem;
    color: #64748b;
    line-height: 1.45;
    margin-bottom: 22px;
    max-width: 290px;
}

.pin-alert {
    width: 100%;
    border-radius: 12px;
    font-size: 0.82rem;
    padding: 8px 12px;
    margin-bottom: 16px;
}

.pin-dots-wrap {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 16px;
    margin-bottom: 26px;
}

.pin-dot {
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background: #e2e8f0;
    border: 2px solid #cbd5e1;
    transition: all 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.pin-dot.filled {
    background: #3390ec;
    border-color: #3390ec;
    transform: scale(1.22);
    box-shadow: 0 0 0 4px rgba(51, 144, 236, 0.22);
}

.pin-dot.shake {
    animation: shakeAnim 0.38s ease-in-out;
}

@keyframes shakeAnim {
    0%, 100% { transform: translateX(0); }
    20%, 60% { transform: translateX(-8px); }
    40%, 80% { transform: translateX(8px); }
}

.pin-keypad {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    width: 100%;
    max-width: 280px;
    margin-bottom: 22px;
}

.btn-pin-num {
    height: 56px;
    border-radius: 16px;
    font-size: 1.35rem;
    font-weight: 600;
    color: #0f172a;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    user-select: none;
    -webkit-tap-highlight-color: transparent;
    transition: all 0.15s ease;
}

.btn-pin-num:hover {
    background: #f1f5f9;
    border-color: #cbd5e1;
    color: #3390ec;
    transform: translateY(-1px);
    box-shadow: 0 3px 6px rgba(15, 23, 42, 0.06);
}

.btn-pin-num:active {
    background: #e2e8f0;
    transform: scale(0.96);
    box-shadow: none;
}

.btn-pin-action {
    height: 56px;
    border-radius: 16px;
    font-size: 1.15rem;
    background: transparent;
    border: 1px solid transparent;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    user-select: none;
    -webkit-tap-highlight-color: transparent;
    transition: all 0.15s ease;
}

.btn-pin-action:hover {
    background: #f1f5f9;
    border-color: #e2e8f0;
}

.btn-pin-action:active {
    transform: scale(0.94);
}

.btn-pin-unlock {
    width: 100%;
    max-width: 280px;
    height: 48px;
    border-radius: 14px;
    font-size: 0.95rem;
    font-weight: 600;
    letter-spacing: 0.01em;
    color: #ffffff !important;
    background: linear-gradient(135deg, #3390ec 0%, #2076d2 100%);
    border: none;
    box-shadow: 0 4px 14px rgba(51, 144, 236, 0.35);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-pin-unlock:hover {
    background: linear-gradient(135deg, #2b84dc 0%, #1a6ac2 100%);
    box-shadow: 0 6px 20px rgba(51, 144, 236, 0.45);
    transform: translateY(-1px);
}

.btn-pin-unlock:active {
    transform: scale(0.98);
    box-shadow: 0 2px 8px rgba(51, 144, 236, 0.25);
}

/* Backward compatibility aliases */
.keypad-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    width: 100%;
    max-width: 280px;
    margin-bottom: 22px;
}
.btn-pin-key {
    height: 56px;
    border-radius: 16px;
    font-size: 1.35rem;
    font-weight: 600;
    color: #0f172a;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    transition: all 0.15s ease;
}
.btn-pin-key-sub {
    height: 56px;
    border-radius: 16px;
    font-size: 1.15rem;
    background: transparent;
    border: none;
    transition: all 0.15s ease;
}

@media (max-width: 575.98px) {
    .pin-card {
        padding: 24px 20px 22px 20px;
        border-radius: 20px;
    }
    .pin-badge {
        width: 50px;
        height: 50px;
        font-size: 1.2rem;
        margin-bottom: 14px;
    }
    .pin-title {
        font-size: 1.18rem;
    }
    .pin-subtitle {
        font-size: 0.8rem;
        margin-bottom: 18px;
    }
    .pin-keypad, .keypad-grid {
        gap: 10px;
        max-width: 260px;
        margin-bottom: 18px;
    }
    .btn-pin-num, .btn-pin-action, .btn-pin-key, .btn-pin-key-sub {
        height: 52px;
        font-size: 1.25rem;
        border-radius: 14px;
    }
    .btn-pin-unlock {
        height: 46px;
        max-width: 260px;
    }
}

/* Scroll Bottom Button */
.scroll-down-btn {
    position: absolute;
    bottom: 95px;
    right: 25px;
    z-index: 10;
    font-size: 0.8rem;
    font-weight: 600;
    padding: 6px 14px;
    background: #ffffff !important;
    color: #707579 !important;
    border: 1px solid #dfe5ec !important;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15) !important;
}

/* Emoji Picker Drawer */
.emoji-picker-drawer {
    position: absolute;
    bottom: 105px;
    left: 20px;
    width: 320px;
    max-width: 90vw;
    height: 320px;
    background: #16181d;
    border: 1px solid #2c2f38 !important;
    border-radius: 12px;
    z-index: 50;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}
#drawerMediaEmojis {
    display: flex;
    flex-direction: column;
    flex: 1 1 0;
    min-height: 0;
    overflow: hidden;
}
.emoji-picker-drawer .bg-light {
    background: #1e2026 !important;
    border-color: #2c2f38 !important;
}
.emoji-picker-drawer .form-control {
    background: #16181d !important;
    border-color: #2c2f38 !important;
    color: #ffffff !important;
}
.emoji-picker-drawer .input-group-text {
    background: #16181d !important;
    border-color: #2c2f38 !important;
}
.emoji-category-tabs {
    background: #16181d !important;
    border-color: #2c2f38 !important;
}
.btn-emoji-tab {
    font-size: 0.75rem;
    border: none;
    background: #212329;
    color: #3b82f6;
    padding: 3px 8px;
    border-radius: 6px;
    white-space: nowrap;
}
.btn-emoji-tab.active {
    background: #3875f6;
    color: #ffffff;
    font-weight: 600;
}
@media (hover:none){.bubble-quick-actions{opacity:.85 !important}}
.emoji-grid {
    flex: 1 1 0;
    min-height: 0;
    overflow-y: auto !important;
    overflow-x: hidden;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(38px, 1fr));
    gap: 4px;
    background: #16181d;
    overscroll-behavior: contain;
    -webkit-overflow-scrolling: touch;
}
.emoji-grid::-webkit-scrollbar {
    width: 6px;
}
.emoji-grid::-webkit-scrollbar-thumb {
    background: #2c2f38;
    border-radius: 10px;
}
.emoji-grid::-webkit-scrollbar-thumb:hover {
    background: #3875f6;
}
.emoji-grid-item {
    font-size: 1.3rem;
    padding: 5px;
    text-align: center;
    border-radius: 6px;
    cursor: pointer;
    user-select: none;
    transition: all 0.12s ease;
}
.emoji-grid-item:hover {
    background: #212329;
    transform: scale(1.2);
}

/* ========================================================= */
/* WHITE THEME / LIGHT MODE STYLES                           */
/* ========================================================= */
.chat-main-card.chat-theme-white {
    --chat-bg: #f8fafc;
    --chat-surface: #ffffff;
    --chat-surface-2: #f1f5f9;
    --chat-border: #e2e8f0;
    --chat-text: #0f172a;
    --chat-text-muted: #64748b;
    --bubble-own: linear-gradient(135deg, #2563eb, #3b82f6);
    --bubble-own-text: #ffffff;
    --bubble-other: #ffffff;
    --bubble-other-text: #0f172a;
    --bubble-other-border: #e2e8f0;
    --accent: #2563eb;
    --reply-bg: #eef2fb;
    --reply-text: #1f2937;
    --reply-border: rgba(37, 99, 235, 0.25);
    --reply-accent: #2563eb;
    --edit-bg: #fef9c3;
    --edit-text: #78350f;
    --edit-border: rgba(217, 119, 6, 0.3);
    --edit-accent: #d97706;
    --reaction-bg: #ffffff;
    --reaction-border: #cbd5e1;
    --reaction-text: #1f2937;
    --scrollbar-thumb: #cbd5e1;
    background: var(--chat-bg) !important;
    border-color: var(--chat-border) !important;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08) !important;
}

.chat-main-card.chat-theme-white .telegram-header {
    background: #ffffff !important;
    border-bottom: 1px solid #e2e8f0 !important;
}
.chat-main-card.chat-theme-white .telegram-header h4 {
    color: #0f172a !important;
}
.chat-main-card.chat-theme-white .telegram-header .text-white-50 {
    color: #64748b !important;
}
.chat-main-card.chat-theme-white .btn-telegram-header {
    background: #f1f5f9 !important;
    border: 1px solid #e2e8f0 !important;
    color: #334155 !important;
}
.chat-main-card.chat-theme-white .btn-telegram-header:hover {
    background: #e2e8f0 !important;
    color: #0f172a !important;
}

.chat-main-card.chat-theme-white .chat-messages-container {
    background: #ffffff !important;
}
.chat-main-card.chat-theme-white .chat-messages-container::-webkit-scrollbar-thumb {
    background: #cbd5e1;
}

/* SENDER 2 (INCOMING / LEFT) IN WHITE THEME */
.chat-main-card.chat-theme-white .message-row.sender-2-row .message-bubble {
    background: #f1f5f9 !important;
    color: #0f172a !important;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05) !important;
    border: 1px solid #e2e8f0 !important;
}
.chat-main-card.chat-theme-white .message-row.sender-2-row .bubble-sender-name {
    color: #0f172a !important;
    font-weight: 700 !important;
}
.chat-main-card.chat-theme-white .message-row.sender-2-row .bubble-meta {
    color: #64748b !important;
}
.chat-main-card.chat-theme-white .avatar-sender-2 {
    background: #e2e8f0 !important;
    border: 1px solid #cbd5e1 !important;
    color: #0f172a !important;
    font-weight: 700 !important;
}

/* SENDER 1 (OUTGOING / RIGHT) IN WHITE THEME */
.chat-main-card.chat-theme-white .message-row.sender-1-row .message-bubble {
    background: #3875f6 !important;
    color: #ffffff !important;
    box-shadow: 0 2px 6px rgba(56, 117, 246, 0.25) !important;
}

/* DATE DIVIDERS IN WHITE THEME */
.chat-main-card.chat-theme-white .date-divider span {
    background: #f8fafc !important;
    color: #64748b !important;
    border-color: #e2e8f0 !important;
}

/* INPUT FOOTER & CAPSULE IN WHITE THEME */
.chat-main-card.chat-theme-white .telegram-footer {
    background: #ffffff !important;
    border-top: 1px solid #e2e8f0 !important;
}
.chat-main-card.chat-theme-white .telegram-persona-capsule {
    background: #f1f5f9 !important;
    border-color: #e2e8f0 !important;
}
.chat-main-card.chat-theme-white .telegram-persona-capsule .persona-tab {
    color: #64748b !important;
}
.chat-main-card.chat-theme-white .telegram-persona-capsule input[type="radio"]:checked + .persona-tab {
    background: #3875f6 !important;
    color: #ffffff !important;
}

.chat-main-card.chat-theme-white .btn-emoji-trigger {
    background: #f8fafc !important;
    border-color: #e2e8f0 !important;
    color: #64748b !important;
}
.chat-main-card.chat-theme-white .btn-emoji-trigger:hover {
    background: #f1f5f9 !important;
    color: #3875f6 !important;
    border-color: #3875f6 !important;
}

.chat-main-card.chat-theme-white .message-textarea {
    background: #f8fafc !important;
    border-color: #e2e8f0 !important;
    color: #0f172a !important;
}
.chat-main-card.chat-theme-white .message-textarea::placeholder {
    color: #94a3b8 !important;
}
.chat-main-card.chat-theme-white .message-textarea:focus {
    border-color: #3875f6 !important;
    box-shadow: 0 0 0 2px rgba(56, 117, 246, 0.2) !important;
}

/* EMOJI DRAWER IN WHITE THEME */
.chat-main-card.chat-theme-white .emoji-picker-drawer {
    background: #ffffff !important;
    border-color: #e2e8f0 !important;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12) !important;
}
.chat-main-card.chat-theme-white .emoji-picker-drawer .bg-light {
    background: #f8fafc !important;
    border-color: #e2e8f0 !important;
}
.chat-main-card.chat-theme-white .emoji-picker-drawer .form-control {
    background: #ffffff !important;
    border-color: #e2e8f0 !important;
    color: #0f172a !important;
}
.chat-main-card.chat-theme-white .emoji-picker-drawer .input-group-text {
    background: #ffffff !important;
    border-color: #e2e8f0 !important;
}
.chat-main-card.chat-theme-white .emoji-category-tabs {
    background: #f8fafc !important;
    border-color: #e2e8f0 !important;
}
.chat-main-card.chat-theme-white .btn-emoji-tab {
    background: #e2e8f0 !important;
    color: #475569 !important;
}
.chat-main-card.chat-theme-white .btn-emoji-tab.active {
    background: #3875f6 !important;
    color: #ffffff !important;
}
.chat-main-card.chat-theme-white .emoji-grid {
    background: #ffffff !important;
}
.chat-main-card.chat-theme-white .emoji-grid-item:hover {
    background: #f1f5f9 !important;
}

/* ========================================================= */
/* TELEGRAM DROPDOWN MENU FOR MOBILE ACTIONS                 */
/* ========================================================= */
.telegram-dropdown-menu {
    background: #1e2026 !important;
    border: 1px solid #2c2f38 !important;
    border-radius: 12px !important;
    padding: 6px 0 !important;
    min-width: 200px !important;
    z-index: 1050 !important;
}
.telegram-dropdown-menu .dropdown-item {
    color: #e2e8f0 !important;
    font-size: 0.83rem !important;
    font-weight: 500 !important;
    padding: 8px 16px !important;
    display: flex !important;
    align-items: center !important;
    transition: background 0.15s ease;
}
.telegram-dropdown-menu .dropdown-item:hover,
.telegram-dropdown-menu .dropdown-item:focus {
    background: #282b34 !important;
    color: #ffffff !important;
}
.telegram-dropdown-menu .dropdown-divider {
    border-color: #2c2f38 !important;
    margin: 4px 0 !important;
}
.chat-main-card.chat-theme-white .telegram-dropdown-menu {
    background: #ffffff !important;
    border-color: #e2e8f0 !important;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12) !important;
}
.chat-main-card.chat-theme-white .telegram-dropdown-menu .dropdown-item {
    color: #334155 !important;
}
.chat-main-card.chat-theme-white .telegram-dropdown-menu .dropdown-item:hover,
.chat-main-card.chat-theme-white .telegram-dropdown-menu .dropdown-item:focus {
    background: #f1f5f9 !important;
    color: #0f172a !important;
}
.chat-main-card.chat-theme-white .telegram-dropdown-menu .dropdown-divider {
    border-color: #e2e8f0 !important;
}

/* ========================================================= */
/* MOBILE RESPONSIVENESS MEDIA QUERIES                       */
/* ========================================================= */
@media (max-width: 767.98px) {
    .message-row.sender-1-row .message-wrapper,
    .message-row.sender-2-row .message-wrapper {
        max-width: 85% !important;
        min-width: 0 !important;
    }
    .message-bubble {
        padding: 8px 12px !important;
        font-size: 0.88rem !important;
        word-break: break-word !important;
        overflow-wrap: anywhere !important;
        min-width: 0 !important;
        max-width: 100% !important;
    }
    .telegram-header {
        margin-top: 0 !important;
        padding: 0 10px !important;
        height: 56px !important;
        min-height: 56px !important;
        border-radius: 0 !important;
    }
    /* Mobile: Top section and toolbar options are strictly excluded from blur */
    .privacy-blur-active .telegram-header,
    .privacy-blur-active .telegram-header *,
    .privacy-blur-active .telegram-header-avatar,
    .privacy-blur-active .telegram-header h4,
    .privacy-blur-active #presenceStatusText,
    .privacy-blur-active #presencePulse,
    .privacy-blur-active #blurBadge,
    .privacy-blur-active .btn-telegram-header {
        filter: none !important;
        -webkit-filter: none !important;
        opacity: 1 !important;
        user-select: auto !important;
        pointer-events: auto !important;
    }
    .btn-telegram-header {
        height: 36px !important;
        min-width: 36px !important;
        width: 36px !important;
        padding: 0 !important;
        font-size: 0.85rem !important;
        border-radius: 50% !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex-shrink: 0 !important;
    }
    .telegram-header-avatar {
        width: 32px !important;
        height: 32px !important;
        font-size: 0.82rem !important;
    }
    .bubble-avatar {
        width: 26px !important;
        height: 26px !important;
        min-width: 26px !important;
        min-height: 26px !important;
        font-size: 0.68rem !important;
    }
    /* Mobile floating action pill so it NEVER causes horizontal overflow */
    .bubble-actions-row {
        position: relative;
        max-width: 100% !important;
    }
    .bubble-quick-actions {
        position: absolute;
        bottom: calc(100% + 4px);
        z-index: 25;
        background: rgba(15, 23, 42, 0.95) !important;
        border: 1px solid rgba(255, 255, 255, 0.15) !important;
        border-radius: 9999px !important;
        padding: 3px 8px !important;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.4) !important;
        backdrop-filter: blur(8px);
    }
    .message-row.sender-1-row .bubble-quick-actions {
        right: 0;
    }
    .message-row.sender-2-row .bubble-quick-actions {
        left: 0;
    }
    .message-row.mobile-active .bubble-quick-actions,
    .bubble-actions-row.mobile-active .bubble-quick-actions {
        opacity: 1 !important;
        pointer-events: auto !important;
        display: inline-flex !important;
    }
    .telegram-persona-capsule .persona-tab {
        padding: 4px 10px !important;
        font-size: 0.74rem !important;
        max-width: 120px !important;
    }
    .btn-emoji-trigger, .btn-send-main {
        width: 40px !important;
        height: 40px !important;
        font-size: 0.95rem !important;
    }
    .message-textarea {
        min-height: 40px !important;
        padding: 9px 14px !important;
        font-size: 16px !important; /* Prevents auto zoom on iOS */
    }
    .message-textarea::placeholder {
        color: var(--chat-text-muted, #94a3b8) !important;
        opacity: 1 !important;
        -webkit-text-fill-color: var(--chat-text-muted, #94a3b8) !important;
        font-size: 15px !important;
    }
    .chat-input-bar-wrap {
        padding-right: 0 !important;
    }
    .participant-switcher-bar {
        padding-right: 0 !important;
    }
    .chat-main-card {
        border-radius: 0 !important;
        border: none !important;
    }
    .emoji-picker-drawer {
        width: calc(100vw - 20px) !important;
        left: 10px !important;
        bottom: 74px !important;
        height: 250px !important;
    }
    .emoji-grid {
        grid-template-columns: repeat(6, 1fr) !important;
    }
    .scroll-down-btn {
        bottom: 76px !important;
        right: 14px !important;
        font-size: 0.75rem !important;
        padding: 4px 10px !important;
    }
    .btn-pin-key, .btn-pin-key-sub {
        height: 48px !important;
        font-size: 1.2rem !important;
    }
    .keypad-grid {
        max-width: 230px !important;
        gap: 8px !important;
    }
    .pin-dot {
        width: 13px !important;
        height: 13px !important;
    }
}

/* ========================================================= */
/* SEARCH BAR & HIGHLIGHTING                                 */
/* ========================================================= */
.chat-search-bar {
    background: #111317 !important;
    border-bottom: 1px solid #282b34;
    transition: all 0.2s ease;
}
.search-highlight {
    background-color: #facc15 !important;
    color: #000000 !important;
    padding: 0 2px;
    border-radius: 2px;
    font-weight: 700;
}
.search-dimmed {
    opacity: 0.25 !important;
}

/* ========================================================= */
/* PINNED MESSAGE BANNER                                     */
/* ========================================================= */
.pinned-banner {
    background: rgba(30, 41, 59, 0.95) !important;
    border-bottom: 1px solid rgba(245, 158, 11, 0.4);
    cursor: pointer;
    backdrop-filter: blur(8px);
    transition: background 0.15s ease;
}
.pinned-banner:hover {
    background: rgba(51, 65, 85, 0.95) !important;
}

/* ========================================================= */
/* REPLY & EDIT BANNERS IN INPUT AREA                        */
/* ========================================================= */
.reply-banner, .edit-banner {
    width: 100%;
    margin-bottom: 8px;
    animation: fadeInSlide 0.18s ease-out;
}
@keyframes fadeInSlide {
    from { opacity: 0; transform: translateY(-4px); }
    to { opacity: 1; transform: translateY(0); }
}

.reply-banner-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    padding: 8px 12px;
    border-radius: 12px;
    background: var(--reply-bg, #1b2540) !important;
    border: 1px solid var(--reply-border, rgba(96, 165, 250, 0.35)) !important;
    border-left: 3.5px solid var(--reply-accent, #60a5fa) !important;
    box-sizing: border-box;
    gap: 8px;
}
.reply-banner-content {
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 0;
    flex: 1 1 auto;
    overflow: hidden;
    font-size: 0.82rem;
    line-height: 1.4;
}
.reply-icon {
    color: var(--reply-accent, #60a5fa) !important;
    flex-shrink: 0;
    font-size: 0.85rem;
}
.reply-sender {
    color: var(--reply-accent, #60a5fa) !important;
    font-weight: 700 !important;
    flex-shrink: 0;
    max-width: 120px;
}
.reply-colon {
    color: var(--reply-accent, #60a5fa) !important;
    font-weight: 700 !important;
    margin-left: -4px;
    margin-right: 2px;
    flex-shrink: 0;
}
.reply-preview-text {
    color: var(--reply-text, #e6ecff) !important;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    min-width: 0;
    flex: 1 1 auto;
    font-weight: 500;
}
.btn-reply-close {
    background: transparent !important;
    border: none !important;
    color: var(--reply-text, #e6ecff) !important;
    opacity: 0.65;
    padding: 0 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    border-radius: 6px;
    flex-shrink: 0;
    width: 28px !important;
    height: 28px !important;
    transition: all 0.15s ease;
}
.btn-reply-close:hover {
    opacity: 1;
    background: rgba(255, 255, 255, 0.12) !important;
    color: var(--reply-text, #ffffff) !important;
}

.edit-banner-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    padding: 8px 12px;
    border-radius: 12px;
    background: var(--edit-bg, #2d2415) !important;
    border: 1px solid var(--edit-border, rgba(245, 158, 11, 0.4)) !important;
    border-left: 3.5px solid var(--edit-accent, #f59e0b) !important;
    box-sizing: border-box;
    gap: 8px;
}
.edit-banner-content {
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 0;
    flex: 1 1 auto;
    overflow: hidden;
    font-size: 0.82rem;
    line-height: 1.4;
}
.edit-icon {
    color: var(--edit-accent, #f59e0b) !important;
    flex-shrink: 0;
    font-size: 0.85rem;
}
.edit-label {
    color: var(--edit-accent, #f59e0b) !important;
    font-weight: 700 !important;
    flex-shrink: 0;
}
.edit-hint {
    color: var(--edit-text, #fef3c7) !important;
    opacity: 0.75;
    font-size: 0.75rem;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    min-width: 0;
}
.btn-edit-close {
    background: transparent !important;
    border: none !important;
    color: var(--edit-text, #fef3c7) !important;
    opacity: 0.65;
    padding: 0 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    border-radius: 6px;
    flex-shrink: 0;
    width: 28px !important;
    height: 28px !important;
    transition: all 0.15s ease;
}
.btn-edit-close:hover {
    opacity: 1;
    background: rgba(255, 255, 255, 0.12) !important;
    color: var(--edit-text, #ffffff) !important;
}

/* ========================================================= */
/* BUBBLE REPLY QUOTE PREVIEWS                               */
/* ========================================================= */
.bubble-reply-preview {
    background: rgba(0, 0, 0, 0.25) !important;
    border-left: 3px solid var(--accent, #60a5fa) !important;
    padding: 6px 10px !important;
    border-radius: 8px !important;
    margin-bottom: 6px !important;
    font-size: 0.78rem !important;
    line-height: 1.35 !important;
    cursor: pointer;
    user-select: none;
    max-width: 100%;
    transition: background 0.15s ease;
}
.bubble-reply-preview:hover {
    background: rgba(0, 0, 0, 0.35) !important;
}
.sender-1-row .bubble-reply-preview {
    background: rgba(0, 0, 0, 0.22) !important;
    border-left-color: #ffffff !important;
}
.sender-1-row .bubble-reply-preview .reply-sender {
    color: #ffffff !important;
    font-weight: 700;
    font-size: 0.75rem;
    margin-bottom: 2px;
}
.sender-1-row .bubble-reply-preview .reply-text {
    color: rgba(255, 255, 255, 0.92) !important;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.sender-2-row .bubble-reply-preview {
    background: rgba(0, 0, 0, 0.2) !important;
    border-left-color: #48abf7 !important;
}
.sender-2-row .bubble-reply-preview .reply-sender {
    color: #48abf7 !important;
    font-weight: 700;
    font-size: 0.75rem;
    margin-bottom: 2px;
}
.sender-2-row .bubble-reply-preview .reply-text {
    color: #e2e8f0 !important;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* White Theme overrides for Bubble Reply Quote */
.chat-main-card.chat-theme-white .sender-2-row .bubble-reply-preview {
    background: #f1f5f9 !important;
    border-left-color: #2563eb !important;
}
.chat-main-card.chat-theme-white .sender-2-row .bubble-reply-preview .reply-sender {
    color: #2563eb !important;
}
.chat-main-card.chat-theme-white .sender-2-row .bubble-reply-preview .reply-text {
    color: #334155 !important;
}

/* ========================================================= */
/* REACTIONS PILLS & QUICK REACTION BAR                      */
/* ========================================================= */
.bubble-reactions-row {
    display: flex;
    flex-wrap: wrap;
    gap: 3px;
    margin-top: 4px;
}
.sender-1-row .bubble-reactions-row {
    justify-content: flex-end;
}
/* Universal Cross-Platform High-DPI Emoji Font Stack */
.emoji-font,
.reaction-pill,
.reaction-emoji,
.reaction-count,
.reaction-pill span,
.bubble-reactions span,
.emoji-grid-item,
.emoji-category-tabs button,
.message-bubble,
.message-content {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Apple Color Emoji", "Segoe UI Emoji", "Noto Color Emoji", "Twemoji Mozilla", sans-serif;
}

.reaction-pill {
    background: var(--reaction-bg, rgba(15, 23, 42, 0.85)) !important;
    border: 1px solid var(--reaction-border, rgba(71, 85, 105, 0.6)) !important;
    color: var(--reaction-text, #f1f5f9) !important;
    border-radius: 9999px !important;
    padding: 2px 7px !important;
    font-size: 0.72rem !important;
    line-height: 1.2 !important;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    user-select: none;
    transition: transform 0.12s ease;
}
.reaction-pill:hover {
    transform: scale(1.1);
}
.reaction-pill.active {
    background: rgba(37, 99, 235, 0.35) !important;
    border-color: #3b82f6 !important;
    color: #93c5fd !important;
    font-weight: 700;
}
.reaction-emoji {
    font-size: 0.82rem;
    line-height: 1;
    display: inline-block;
}
.reaction-count {
    font-weight: 700;
    font-size: 0.7rem;
}
.chat-main-card.chat-theme-white .reaction-pill {
    background: #ffffff !important;
    border: 1px solid #cbd5e1 !important;
    color: #1e293b !important;
    box-shadow: 0 1px 2px rgba(0,0,0,0.06);
}
.chat-main-card.chat-theme-white .reaction-pill.active {
    background: #eff6ff !important;
    border-color: #3b82f6 !important;
    color: #1d4ed8 !important;
}
.quick-reaction-bar, .quick-reactions-bar {
    position: absolute;
    bottom: calc(100% + 4px);
    background: #1e293b;
    border: 1px solid #334155;
    border-radius: 9999px;
    padding: 2px 6px;
    display: flex;
    gap: 4px;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.4);
    z-index: 20;
    animation: fadeInSlide 0.15s ease-out;
}

/* Mobile Active Actions & Accessibility */
.bubble-actions-row.mobile-active .bubble-quick-actions {
    opacity: 1 !important;
    pointer-events: auto !important;
}
@media (prefers-reduced-motion: reduce) {
    *, ::before, ::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
        scroll-behavior: auto !important;
    }
}
.btn-telegram-header:focus-visible,
.btn-emoji-trigger:focus-visible,
.btn-send-main:focus-visible,
.btn-bubble-action:focus-visible,
.reaction-pill:focus-visible,
.persona-tab:focus-visible {
    outline: 2px solid var(--accent, #3b82f6) !important;
    outline-offset: 2px !important;
}
.sender-1-row .quick-reaction-bar, .sender-1-row .quick-reactions-bar {
    right: 0;
}
.sender-2-row .quick-reaction-bar, .sender-2-row .quick-reactions-bar {
    left: 0;
}
.quick-reaction-btn {
    background: none;
    border: none;
    font-size: 1.15rem;
    padding: 2px 4px;
    cursor: pointer;
    transition: transform 0.12s ease;
    user-select: none;
}
.quick-reaction-btn:hover {
    transform: scale(1.3);
}

/* Double-Tap Heart Pop Burst Animation */
.heart-pop-animation {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(0.5);
    font-size: 2.2rem;
    pointer-events: none;
    animation: heartBurst 0.65s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
    z-index: 50;
}
@keyframes heartBurst {
    0% { transform: translate(-50%, -50%) scale(0.3); opacity: 0.9; }
    50% { transform: translate(-50%, -50%) scale(1.4); opacity: 1; }
    100% { transform: translate(-50%, -70%) scale(1.1); opacity: 0; }
}

/* ========================================================= */
/* STICKERS & GIFS GRIDS                                     */
/* ========================================================= */
.stickers-grid, .gifs-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 6px;
    max-height: 200px;
    overflow-y: auto;
}
.sticker-item, .gif-item {
    background: #1e2026;
    border: 1px solid #2a2e39;
    border-radius: 10px;
    padding: 8px;
    font-size: 0.8rem;
    font-weight: 600;
    color: #e2e8f0;
    text-align: center;
    cursor: pointer;
    transition: all 0.12s ease;
    user-select: none;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}
.sticker-item:hover, .gif-item:hover {
    background: #2a2e39;
    transform: translateY(-2px);
    border-color: #3b82f6;
    color: #ffffff;
}

/* ========================================================= */
/* THEMES & THEME CARD SELECTION                             */
/* ========================================================= */
.theme-card {
    background: #1e2026;
    border: 2px solid #2a2e39;
    border-radius: 12px;
    padding: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
    color: #ffffff;
    transition: all 0.15s ease;
}
.theme-card:hover {
    background: #272a33;
    border-color: #475569;
    color: #ffffff;
}
.theme-card.active {
    border-color: #3b82f6 !important;
    background: #1e2638 !important;
}
.theme-swatch {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: inline-block;
    flex-shrink: 0;
}
.theme-name {
    font-size: 0.82rem;
    font-weight: 600;
}

/* OCEAN BLUE THEME */
.chat-main-card.chat-theme-ocean .telegram-header {
    background: #0b1329 !important;
    border-color: #1e293b !important;
}
.chat-main-card.chat-theme-ocean .chat-messages-container {
    background: #060b18 !important;
}
.chat-main-card.chat-theme-ocean .telegram-footer {
    background: #0b1329 !important;
    border-color: #1e293b !important;
}
.chat-main-card.chat-theme-ocean .message-row.sender-1-row .message-bubble {
    background: linear-gradient(135deg, #0284c7, #0ea5e9) !important;
}

/* EMERALD FOREST THEME */
.chat-main-card.chat-theme-emerald .telegram-header {
    background: #03231a !important;
    border-color: #064e3b !important;
}
.chat-main-card.chat-theme-emerald .chat-messages-container {
    background: #021812 !important;
}
.chat-main-card.chat-theme-emerald .telegram-footer {
    background: #03231a !important;
    border-color: #064e3b !important;
}
.chat-main-card.chat-theme-emerald .message-row.sender-1-row .message-bubble {
    background: linear-gradient(135deg, #059669, #10b981) !important;
}

/* AMETHYST VIOLET THEME */
.chat-main-card.chat-theme-amethyst .telegram-header {
    background: #1b0a33 !important;
    border-color: #3b0764 !important;
}
.chat-main-card.chat-theme-amethyst .chat-messages-container {
    background: #100520 !important;
}
.chat-main-card.chat-theme-amethyst .telegram-footer {
    background: #1b0a33 !important;
    border-color: #3b0764 !important;
}
.chat-main-card.chat-theme-amethyst .message-row.sender-1-row .message-bubble {
    background: linear-gradient(135deg, #7c3aed, #9333ea) !important;
}

/* Hardening/UI fixes 2026-12-22 */
.chat-main-card.chat-theme-white .message-bubble, .chat-main-card.chat-theme-white .message-bubble * { color:#0f172a !important; }
.chat-main-card.chat-theme-white .sender-1-row .message-bubble, .chat-main-card.chat-theme-white .sender-1-row .message-bubble * { color:#fff !important; }
.pin-dot{background:#fff !important;border:2px solid #94a3b8 !important}
.pin-dot.filled{background:#3390ec !important;border-color:#3390ec !important}
.chat-skeleton{padding:24px;color:#94a3b8;text-align:center}

/* Dark themes: headings/text always light */
.chat-main-card:not(.chat-theme-white){color:#f1f5f9}
.chat-main-card:not(.chat-theme-white) h1,.chat-main-card:not(.chat-theme-white) h2,.chat-main-card:not(.chat-theme-white) h3,.chat-main-card:not(.chat-theme-white) h4,.chat-main-card:not(.chat-theme-white) h5,.chat-main-card:not(.chat-theme-white) h6,.chat-main-card:not(.chat-theme-white) .card-title{color:#ffffff !important}
.chat-main-card:not(.chat-theme-white) .text-muted,.chat-main-card:not(.chat-theme-white) .text-white-50{color:#cbd5e1 !important}
.chat-main-card:not(.chat-theme-white) #emptyChat h6{color:#ffffff !important}
.chat-main-card:not(.chat-theme-white) #emptyChat p{color:#cbd5e1 !important;opacity:1 !important}
.chat-main-card:not(.chat-theme-white) .message-text{color:#f8fafc}
.chat-main-card:not(.chat-theme-white) .persona-tab{color:#e2e8f0}
.chat-main-card:not(.chat-theme-white) .message-textarea{color:#f8fafc !important}
.chat-main-card:not(.chat-theme-white) .message-textarea::placeholder{color:#94a3b8 !important}
.chat-main-card:not(.chat-theme-white) #emojiSearchInput{color:#f8fafc !important}
.chat-main-card:not(.chat-theme-white) #emojiSearchInput::placeholder{color:#94a3b8}
.chat-main-card:not(.chat-theme-white) .btn-telegram-header{color:#f1f5f9}
.emoji-grid-item{cursor:pointer}
#chatMainCard{--wn-font-size:0.95rem}
#chatMainCard .message-text{font-size:var(--wn-font-size) !important}
#chatMainCard .message-textarea{font-size:var(--wn-font-size) !important}
.font-size-btn.active{background:#2563eb !important;color:#fff !important;border-color:#2563eb !important}
.quick-reaction-more{font-size:1rem;font-weight:700;color:inherit;background:rgba(127,127,127,.25);border-radius:50%;width:32px;height:32px}
/* ===== Mobile hardening: chat + notes (360-430px, keyboard) ===== */
.message-bubble img,.message-bubble video{max-width:100% !important;height:auto;border-radius:10px}
.message-bubble audio{max-width:100%}
.message-text{overflow-wrap:anywhere;word-break:break-word}
#chatSearchBar input{min-width:0}
.telegram-persona-capsule{max-width:100%}
.persona-tab span:last-child{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
@media (max-width:767.98px){
  /* Notes header Chat/New buttons keep their labels (not forced 36px circles) */
  #notesPanel .btn-telegram-header{width:auto !important;min-width:40px !important;padding:0 12px !important;border-radius:9999px !important}
  /* Composer: 3 round buttons + textarea fit 360px */
  .chat-input-inner{gap:6px}
  .btn-emoji-trigger,.btn-send-main{width:40px !important;height:40px !important;min-width:40px !important;flex-shrink:0}
  #chatMainCard .message-textarea{font-size:16px !important;padding:9px 12px !important}
  .telegram-footer{padding-left:8px !important;padding-right:8px !important}
  .persona-tab{max-width:38vw !important}
  .message-row.sender-1-row .message-wrapper,.message-row.sender-2-row .message-wrapper{max-width:88% !important}
  .quick-reaction-bar,.quick-reactions-bar{max-width:calc(100vw - 24px);overflow-x:auto}
  .chat-search-bar .d-flex{padding-left:10px !important;padding-right:10px !important;gap:6px !important}
  #searchResultsBadge{flex-shrink:0}
  .wn-notes-body{padding:10px !important;-webkit-overflow-scrolling:touch}
  #notesSearch,#noteTitle,#noteBody{font-size:16px !important}
  #noteEditor .d-flex .btn{flex:1}
  .pin-screen-container{padding:12px 8px;overflow-y:auto}
  .modal-body{padding:16px !important}
}
@media (max-width:767.98px){
  /* Round 2: safe-area, tap targets, notes/settings fit */
  .telegram-footer{padding-bottom:calc(8px + env(safe-area-inset-bottom)) !important}
  .telegram-header .btn-telegram-header{min-width:40px;min-height:40px}
  .telegram-header h4{font-size:1rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
  #presenceStatusText{overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:42vw}
  .wn-note{overflow-wrap:anywhere}
  .wn-note .btn-sm{min-width:36px;min-height:36px}
  .emoji-picker-drawer{left:8px !important;right:8px;width:auto !important;max-width:none}
  #chatSettingsModal .d-flex{flex-wrap:wrap;row-gap:6px}
  .message-bubble{max-width:100%}
  .attachment-chip{max-width:100%;overflow-wrap:anywhere}
}
/* ===== Screenshot fixes 2026-12-24: mobile dark Work Notes ===== */
@media (max-width:767.98px){
  /* White dashboard topbar strip overlapped dark chat: hide it on this page,
     chat/notes header is the only header; reclaim full height */
  .main-header{display:none !important}
  body,.main-panel,.main-panel>.container,.main-panel .page-inner{background:#121624 !important}
  .main-panel>.container{margin-top:0 !important;height:100dvh !important;max-height:100dvh !important}
  .telegram-header{border-radius:0 !important;padding-top:env(safe-area-inset-top) !important;height:calc(52px + env(safe-area-inset-top)) !important;min-height:calc(52px + env(safe-area-inset-top)) !important}
  /* Header icon buttons smaller (were 36-40px, icons 18px) */
  .telegram-header .btn-telegram-header{width:32px !important;height:32px !important;min-width:32px !important;min-height:32px !important;padding:0 !important;border-radius:9999px !important;font-size:.78rem !important}
  .telegram-header .btn-telegram-header i{font-size:14px !important}
  #notesPanel .btn-telegram-header{width:auto !important;min-width:32px !important;padding:0 10px !important}
  .telegram-header .d-flex{gap:4px !important}
  /* Settings modal: padding + title wrap */
  #chatSettingsModal .modal-dialog{margin:10px !important;max-width:calc(100vw - 20px) !important}
  #chatSettingsModal .modal-header{padding:12px 14px !important}
  #chatSettingsModal .modal-body{padding:14px !important}
  #chatSettingsModal .modal-footer{padding:10px 14px !important}
  #chatSettingsModal .modal-title{font-size:.95rem !important;line-height:1.3}
  /* Theme cards: name wraps cleanly in 2 lines, no squeeze */
  #themePickerGrid .theme-card{padding:8px !important;gap:8px !important;min-height:52px;text-align:left;justify-content:flex-start}
  #themePickerGrid .theme-swatch{width:20px;height:20px}
  #themePickerGrid .theme-name{font-size:.78rem;line-height:1.25;overflow-wrap:break-word;word-break:normal;min-width:0}
  /* Log Options: fixed-width icons, even spacing */
  #chatSettingsModal .d-grid>.btn{display:flex;align-items:center;gap:10px;padding:10px 12px !important;min-height:44px;text-align:left}
  #chatSettingsModal .d-grid>.btn>i{width:20px;flex:0 0 20px;text-align:center;margin:0 !important;font-size:15px}
  /* Privacy toggles: always right-aligned, never wrap under label */
  #chatSettingsModal .justify-content-between{flex-wrap:nowrap !important;gap:12px}
  #chatSettingsModal .justify-content-between>div:first-child{flex:1 1 auto;min-width:0}
  #chatSettingsModal .form-check.form-switch{margin-left:auto !important;flex:0 0 auto;padding-left:0 !important;display:flex;align-items:center}
  #chatSettingsModal .form-switch .form-check-input{margin-left:0 !important;width:2.6em;height:1.35em;flex-shrink:0}
}
</style>

<!-- JAVASCRIPT LOGIC -->
<script>
    /* Mobile keyboard: shrink app to visual viewport so composer stays visible (iOS/Android) */
    (function(){
        if (!window.visualViewport) return;
        var apply = function(){
            var h = window.visualViewport.height;
            document.documentElement.style.setProperty('--vvh', h + 'px');
            var c = document.querySelector('.main-panel > .container');
            if (c && window.innerWidth < 992) {
                var off = window.innerWidth < 768 ? 0 : 56;
                c.style.height = 'calc(' + h + 'px - ' + off + 'px)';
                c.style.maxHeight = 'calc(' + h + 'px - ' + off + 'px)';
            } else if (c) { c.style.height=''; c.style.maxHeight=''; }
        };
        window.visualViewport.addEventListener('resize', apply);
        window.visualViewport.addEventListener('scroll', apply);
        apply();
    })();
    /* =================================================== */
    /* PIN KEYPAD & VERIFICATION SCRIPT                    */
    /* =================================================== */
    let currentPin = '';

    function enterDigit(digit) {
        if (currentPin.length < 4) {
            currentPin += digit;
            updatePinUi();
            if (currentPin.length === 4) {
                setTimeout(submitPin, 180);
            }
        }
    }

    function backspacePin() {
        if (currentPin.length > 0) {
            currentPin = currentPin.slice(0, -1);
            updatePinUi();
        }
    }

    function clearPin() {
        currentPin = '';
        updatePinUi();
    }

    function updatePinUi() {
        for (let i = 0; i < 4; i++) {
            const dot = document.getElementById('dot-' + i);
            if (dot) {
                if (i < currentPin.length) {
                    dot.classList.add('filled');
                } else {
                    dot.classList.remove('filled');
                }
            }
        }
    }

    document.addEventListener('keydown', function(e) {
        const pinScreen = document.getElementById('pinSecurityScreen');
        if (!pinScreen || pinScreen.classList.contains('d-none')) return;

        if (e.key >= '0' && e.key <= '9') {
            enterDigit(e.key);
        } else if (e.key === 'Backspace') {
            backspacePin();
        } else if (e.key === 'Enter' && currentPin.length === 4) {
            submitPin();
        }
    });

    function submitPin() {
        if (currentPin.length !== 4) {
            showPinAlert('Please enter a 4-digit PIN code.');
            return;
        }

        const form = document.getElementById('pinForm');
        const alertBox = document.getElementById('pinAlert');
        const btn = document.getElementById('btnSubmitPin');

        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Verifying...';
        }

        fetch(form.action, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ pin: currentPin })
        })
        .then(res => res.json().then(data => ({ status: res.status, body: data })))
        .then(response => {
            if (response.status === 200) {
                @if($state === 'setup_pin')
                    window.location.reload();
                @else
                    unlockChatInUi();
                @endif
            } else {
                showPinAlert(response.body.message || 'Incorrect PIN code.');
                shakePinDots();
                clearPin();
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-unlock-alt me-2"></i> {{ $state === "setup_pin" ? "Set PIN & Continue" : "Verify & Unlock" }}';
                }
            }
        })
        .catch(err => {
            showPinAlert('An error occurred. Please try again.');
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-unlock-alt me-2"></i> Verify & Unlock';
            }
        });
    }

    function unlockChatInUi() {
        const pinScreen = document.getElementById('pinSecurityScreen');
        const chatWrapper = document.getElementById('chatPageWrapper');
        if (pinScreen) pinScreen.classList.add('d-none');
        if (chatWrapper) {
            chatWrapper.classList.remove('d-none');
            chatWrapper.style.display = '';
        }
        startChatEngine();
        loadNotes('');
    }

    function showPinAlert(msg) {
        const alertBox = document.getElementById('pinAlert');
        if (alertBox) {
            alertBox.textContent = msg;
            alertBox.classList.remove('d-none');
        }
    }

    function shakePinDots() {
        const container = document.getElementById('pinDots');
        if (container) {
            container.classList.add('shake');
            setTimeout(() => container.classList.remove('shake'), 400);
        }
    }

    /* =================================================== */
    /* REAL-TIME LOG ENGINE (Emoji, Blur, Single Send)     */
    /* =================================================== */
    let lastMessageId = 0;
    let isPolling = false;
    let pollInterval = null;
    let soundEnabled = localStorage.getItem('chat_sound_enabled') !== 'false';
    let browserNotifEnabled = localStorage.getItem('chat_browser_notif') === 'true';
    let wnFontSize = localStorage.getItem('chat_font_size') || 'm';
    let blurEnabled = localStorage.getItem('chat_blur_enabled') === 'true';
    let themeMode = localStorage.getItem('chat_theme_mode') || 'black'; // 'black' or 'white'
    let participantNames = {
        name1: '{{ $name1 }}',
        name2: '{{ $name2 }}'
    };
    let savedPersona = localStorage.getItem('chat_active_persona');
    let activePersona = (savedPersona && (savedPersona === participantNames.name1 || savedPersona === participantNames.name2)) 
        ? savedPersona 
        : participantNames.name1;
    let audioCtx = null;
    let userIsTyping = false;
    let typingTimer = null;
    let userActiveStatus = localStorage.getItem('chat_active_status') !== 'false';
    let userReadReceipts = localStorage.getItem('chat_read_receipts') !== 'false';
    let activeChatTheme = localStorage.getItem('chat_theme_name') || 'midnight';
    let replyingTo = null;
    let editingMessageId = null;
    let currentPinnedMessage = null;
    let searchActive = false;



    // Full emoji dataset: [emoji, search keywords, category]
    const emojiDataset = [["😀","grinning face","smileys"],["😁","grinning face with smiling eyes","smileys"],["😂","face with tears of joy","smileys"],["😃","smiling face with open mouth","smileys"],["😄","smiling face with open mouth and smiling eyes","smileys"],["😅","smiling face with open mouth and cold sweat","smileys"],["😆","smiling face with open mouth and tightly-closed eyes","smileys"],["😇","smiling face with halo","smileys"],["😈","smiling face with horns","smileys"],["😉","winking face","smileys"],["😊","smiling face with smiling eyes","smileys"],["😋","face savouring delicious food","smileys"],["😌","relieved face","smileys"],["😍","smiling face with heart-shaped eyes","hearts"],["😎","smiling face with sunglasses","smileys"],["😏","smirking face","smileys"],["😐","neutral face","smileys"],["😑","expressionless face","smileys"],["😒","unamused face","smileys"],["😓","face with cold sweat","smileys"],["😔","pensive face","smileys"],["😕","confused face","smileys"],["😖","confounded face","smileys"],["😗","kissing face","smileys"],["😘","face throwing a kiss","smileys"],["😙","kissing face with smiling eyes","smileys"],["😚","kissing face with closed eyes","smileys"],["😛","face with stuck-out tongue","smileys"],["😜","face with stuck-out tongue and winking eye","smileys"],["😝","face with stuck-out tongue and tightly-closed eyes","smileys"],["😞","disappointed face","smileys"],["😟","worried face","smileys"],["😠","angry face","smileys"],["😡","pouting face","smileys"],["😢","crying face","smileys"],["😣","persevering face","smileys"],["😤","face with look of triumph","smileys"],["😥","disappointed but relieved face","smileys"],["😦","frowning face with open mouth","smileys"],["😧","anguished face","smileys"],["😨","fearful face","smileys"],["😩","weary face","smileys"],["😪","sleepy face","smileys"],["😫","tired face","smileys"],["😬","grimacing face","smileys"],["😭","loudly crying face","smileys"],["😮","face with open mouth","smileys"],["😯","hushed face","smileys"],["😰","face with open mouth and cold sweat","smileys"],["😱","face screaming in fear","smileys"],["😲","astonished face","smileys"],["😳","flushed face","smileys"],["😴","sleeping face","smileys"],["😵","dizzy face","smileys"],["😶","face without mouth","smileys"],["😷","face with medical mask","smileys"],["😸","grinning cat face with smiling eyes","smileys"],["😹","cat face with tears of joy","smileys"],["😺","smiling cat face with open mouth","smileys"],["😻","smiling cat face with heart-shaped eyes","hearts"],["😼","cat face with wry smile","smileys"],["😽","kissing cat face with closed eyes","smileys"],["😾","pouting cat face","smileys"],["😿","crying cat face","smileys"],["🙀","weary cat face","smileys"],["🙁","slightly frowning face","smileys"],["🙂","slightly smiling face","smileys"],["🙃","upside-down face","smileys"],["🙄","face with rolling eyes","smileys"],["🙅","face with no good gesture","smileys"],["🙆","face with ok gesture","smileys"],["🙇","person bowing deeply","smileys"],["🙈","see-no-evil monkey","smileys"],["🙉","hear-no-evil monkey","smileys"],["🙊","speak-no-evil monkey","smileys"],["🙋","happy person raising one hand","gestures"],["🙌","person raising both hands in celebration","gestures"],["🙍","person frowning","smileys"],["🙎","person with pouting face","smileys"],["🙏","person with folded hands","gestures"],["🤀","circled cross formee with four dots","objects"],["🤁","circled cross formee with two dots","objects"],["🤂","circled cross formee","objects"],["🤃","left half circle with four dots","objects"],["🤄","left half circle with three dots","objects"],["🤅","left half circle with two dots","objects"],["🤆","left half circle with dot","objects"],["🤇","left half circle","objects"],["🤈","downward facing hook","objects"],["🤉","downward facing notched hook","objects"],["🤊","downward facing hook with dot","objects"],["🤋","downward facing notched hook with dot","objects"],["🤌","pinched fingers","gestures"],["🤍","white heart","hearts"],["🤎","brown heart","hearts"],["🤏","pinching hand","gestures"],["🤐","zipper-mouth face","smileys"],["🤑","money-mouth face","smileys"],["🤒","face with thermometer","smileys"],["🤓","nerd face","smileys"],["🤔","thinking face","smileys"],["🤕","face with head-bandage","smileys"],["🤖","robot face","smileys"],["🤗","hugging face","smileys"],["🤘","sign of the horns","gestures"],["🤙","call me hand","gestures"],["🤚","raised back of hand","gestures"],["🤛","left-facing fist","gestures"],["🤜","right-facing fist","gestures"],["🤝","handshake","gestures"],["🤞","hand with index and middle fingers crossed","gestures"],["🤟","i love you hand sign","gestures"],["🤠","face with cowboy hat","smileys"],["🤡","clown face","smileys"],["🤢","nauseated face","smileys"],["🤣","rolling on the floor laughing","smileys"],["🤤","drooling face","smileys"],["🤥","lying face","smileys"],["🤦","face palm","smileys"],["🤧","sneezing face","smileys"],["🤨","face with one eyebrow raised","smileys"],["🤩","grinning face with star eyes","smileys"],["🤪","grinning face with one large and one small eye","smileys"],["🤫","face with finger covering closed lips","gestures"],["🤬","serious face with symbols covering mouth","smileys"],["🤭","smiling face with smiling eyes and hand covering mouth","gestures"],["🤮","face with open mouth vomiting","smileys"],["🤯","shocked face with exploding head","smileys"],["🤰","pregnant woman","smileys"],["🤱","breast-feeding","smileys"],["🤲","palms up together","gestures"],["🤳","selfie","gestures"],["🤴","prince","smileys"],["🤵","man in tuxedo","smileys"],["🤶","mother christmas","smileys"],["🤷","shrug","smileys"],["🤸","person doing cartwheel","smileys"],["🤹","juggling","smileys"],["🤺","fencer","smileys"],["🤻","modern pentathlon","smileys"],["🤼","wrestlers","smileys"],["🤽","water polo","smileys"],["🤾","handball","gestures"],["🤿","diving mask","smileys"],["🥀","wilted flower","smileys"],["🥁","drum with drumsticks","smileys"],["🥂","clinking glasses","smileys"],["🥃","tumbler glass","smileys"],["🥄","spoon","smileys"],["🥅","goal net","smileys"],["🥆","rifle","smileys"],["🥇","first place medal","smileys"],["🥈","second place medal","smileys"],["🥉","third place medal","smileys"],["🥊","boxing glove","smileys"],["🥋","martial arts uniform","smileys"],["🥌","curling stone","smileys"],["🥍","lacrosse stick and ball","smileys"],["🥎","softball","smileys"],["🥏","flying disc","smileys"],["🥐","croissant","smileys"],["🥑","avocado","smileys"],["🥒","cucumber","smileys"],["🥓","bacon","smileys"],["🥔","potato","smileys"],["🥕","carrot","smileys"],["🥖","baguette bread","smileys"],["🥗","green salad","smileys"],["🥘","shallow pan of food","smileys"],["🥙","stuffed flatbread","smileys"],["🥚","egg","smileys"],["🥛","glass of milk","smileys"],["🥜","peanuts","smileys"],["🥝","kiwifruit","smileys"],["🥞","pancakes","smileys"],["🥟","dumpling","smileys"],["🥠","fortune cookie","smileys"],["🥡","takeout box","smileys"],["🥢","chopsticks","smileys"],["🥣","bowl with spoon","smileys"],["🥤","cup with straw","smileys"],["🥥","coconut","smileys"],["🥦","broccoli","smileys"],["🥧","pie","smileys"],["🥨","pretzel","smileys"],["🥩","cut of meat","smileys"],["🥪","sandwich","smileys"],["🥫","canned food","smileys"],["🥬","leafy green","smileys"],["🥭","mango","smileys"],["🥮","moon cake","smileys"],["🥯","bagel","smileys"],["🥰","smiling face with smiling eyes and three hearts","hearts"],["🥱","yawning face","smileys"],["🥲","smiling face with tear","smileys"],["🥳","face with party horn and party hat","smileys"],["🥴","face with uneven eyes and wavy mouth","smileys"],["🥵","overheated face","smileys"],["🥶","freezing face","smileys"],["🥷","ninja","smileys"],["🥸","disguised face","smileys"],["🥹","face holding back tears","objects"],["🥺","face with pleading eyes","smileys"],["🥻","sari","objects"],["🥼","lab coat","objects"],["🥽","goggles","objects"],["🥾","hiking boot","objects"],["🥿","flat shoe","objects"],["🦀","crab","animals"],["🦁","lion face","animals"],["🦂","scorpion","animals"],["🦃","turkey","animals"],["🦄","unicorn face","animals"],["🦅","eagle","animals"],["🦆","duck","animals"],["🦇","bat","animals"],["🦈","shark","animals"],["🦉","owl","animals"],["🦊","fox face","animals"],["🦋","butterfly","animals"],["🦌","deer","animals"],["🦍","gorilla","animals"],["🦎","lizard","animals"],["🦏","rhinoceros","animals"],["🦐","shrimp","animals"],["🦑","squid","animals"],["🦒","giraffe face","animals"],["🦓","zebra face","animals"],["🦔","hedgehog","animals"],["🦕","sauropod","animals"],["🦖","t-rex","animals"],["🦗","cricket","animals"],["🦘","kangaroo","animals"],["🦙","llama","animals"],["🦚","peacock","animals"],["🦛","hippopotamus","animals"],["🦜","parrot","animals"],["🦝","raccoon","animals"],["🦞","lobster","animals"],["🦟","mosquito","animals"],["🦠","microbe","animals"],["🦡","badger","animals"],["🦢","swan","animals"],["🦣","mammoth","animals"],["🦤","dodo","animals"],["🦥","sloth","animals"],["🦦","otter","animals"],["🦧","orangutan","animals"],["🦨","skunk","animals"],["🦩","flamingo","animals"],["🦪","oyster","animals"],["🦫","beaver","animals"],["🦬","bison","animals"],["🦭","seal","animals"],["🦮","guide dog","animals"],["🦯","probing cane","objects"],["🦰","emoji component red hair","animals"],["🦱","emoji component curly hair","animals"],["🦲","emoji component bald","animals"],["🦳","emoji component white hair","animals"],["🦴","bone","animals"],["🦵","leg","animals"],["🦶","foot","animals"],["🦷","tooth","animals"],["🦸","superhero","animals"],["🦹","supervillain","animals"],["🦺","safety vest","animals"],["🦻","ear with hearing aid","animals"],["🦼","motorized wheelchair","animals"],["🦽","manual wheelchair","animals"],["🦾","mechanical arm","animals"],["🦿","mechanical leg","animals"],["🧀","cheese wedge","animals"],["🧁","cupcake","food"],["🧂","salt shaker","food"],["🧃","beverage box","food"],["🧄","garlic","food"],["🧅","onion","food"],["🧆","falafel","food"],["🧇","waffle","food"],["🧈","butter","food"],["🧉","mate drink","food"],["🧊","ice cube","food"],["🧋","bubble tea","food"],["🧌","troll","objects"],["🧍","standing person","objects"],["🧎","kneeling person","objects"],["🧏","deaf person","gestures"],["🧐","face with monocle","smileys"],["🧑","adult","gestures"],["🧒","child","gestures"],["🧓","older adult","gestures"],["🧔","bearded person","gestures"],["🧕","person with headscarf","gestures"],["🧖","person in steamy room","gestures"],["🧗","person climbing","gestures"],["🧘","person in lotus position","gestures"],["🧙","mage","gestures"],["🧚","fairy","gestures"],["🧛","vampire","gestures"],["🧜","merperson","gestures"],["🧝","elf","gestures"],["🧞","genie","objects"],["🧟","zombie","objects"],["🧠","brain","objects"],["🧡","orange heart","hearts"],["🧢","billed cap","objects"],["🧣","scarf","objects"],["🧤","gloves","objects"],["🧥","coat","objects"],["🧦","socks","objects"],["🧧","red gift envelope","objects"],["🧨","firecracker","objects"],["🧩","jigsaw puzzle piece","objects"],["🧪","test tube","objects"],["🧫","petri dish","objects"],["🧬","dna double helix","objects"],["🧭","compass","objects"],["🧮","abacus","objects"],["🧯","fire extinguisher","objects"],["🧰","toolbox","objects"],["🧱","brick","objects"],["🧲","magnet","objects"],["🧳","luggage","objects"],["🧴","lotion bottle","objects"],["🧵","spool of thread","objects"],["🧶","ball of yarn","objects"],["🧷","safety pin","objects"],["🧸","teddy bear","objects"],["🧹","broom","objects"],["🧺","basket","objects"],["🧻","roll of paper","objects"],["🧼","bar of soap","objects"],["🧽","sponge","objects"],["🧾","receipt","objects"],["🧿","nazar amulet","objects"],["🌀","cyclone","objects"],["🌁","foggy","objects"],["🌂","closed umbrella","objects"],["🌃","night with stars","objects"],["🌄","sunrise over mountains","objects"],["🌅","sunrise","objects"],["🌆","cityscape at dusk","objects"],["🌇","sunset over buildings","objects"],["🌈","rainbow","objects"],["🌉","bridge at night","objects"],["🌊","water wave","objects"],["🌋","volcano","objects"],["🌌","milky way","objects"],["🌍","earth globe europe-africa","objects"],["🌎","earth globe americas","objects"],["🌏","earth globe asia-australia","objects"],["🌐","globe with meridians","objects"],["🌑","new moon symbol","objects"],["🌒","waxing crescent moon symbol","objects"],["🌓","first quarter moon symbol","objects"],["🌔","waxing gibbous moon symbol","objects"],["🌕","full moon symbol","objects"],["🌖","waning gibbous moon symbol","objects"],["🌗","last quarter moon symbol","objects"],["🌘","waning crescent moon symbol","objects"],["🌙","crescent moon","objects"],["🌚","new moon with face","objects"],["🌛","first quarter moon with face","objects"],["🌜","last quarter moon with face","objects"],["🌝","full moon with face","objects"],["🌞","sun with face","objects"],["🌟","glowing star","objects"],["🌠","shooting star","objects"],["🌡","thermometer","objects"],["🌢","black droplet","objects"],["🌣","white sun","objects"],["🌤","white sun with small cloud","objects"],["🌥","white sun behind cloud","objects"],["🌦","white sun behind cloud with rain","objects"],["🌧","cloud with rain","objects"],["🌨","cloud with snow","objects"],["🌩","cloud with lightning","objects"],["🌪","cloud with tornado","objects"],["🌫","fog","objects"],["🌬","wind blowing face","objects"],["🌭","hot dog","food"],["🌮","taco","food"],["🌯","burrito","food"],["🌰","chestnut","food"],["🌱","seedling","food"],["🌲","evergreen tree","food"],["🌳","deciduous tree","food"],["🌴","palm tree","food"],["🌵","cactus","food"],["🌶","hot pepper","food"],["🌷","tulip","food"],["🌸","cherry blossom","food"],["🌹","rose","food"],["🌺","hibiscus","food"],["🌻","sunflower","food"],["🌼","blossom","food"],["🌽","ear of maize","food"],["🌾","ear of rice","food"],["🌿","herb","food"],["🍀","four leaf clover","food"],["🍁","maple leaf","food"],["🍂","fallen leaf","food"],["🍃","leaf fluttering in wind","food"],["🍄","mushroom","food"],["🍅","tomato","food"],["🍆","aubergine","food"],["🍇","grapes","food"],["🍈","melon","food"],["🍉","watermelon","food"],["🍊","tangerine","food"],["🍋","lemon","food"],["🍌","banana","food"],["🍍","pineapple","food"],["🍎","red apple","food"],["🍏","green apple","food"],["🍐","pear","food"],["🍑","peach","food"],["🍒","cherries","food"],["🍓","strawberry","food"],["🍔","hamburger","food"],["🍕","slice of pizza","food"],["🍖","meat on bone","food"],["🍗","poultry leg","food"],["🍘","rice cracker","food"],["🍙","rice ball","food"],["🍚","cooked rice","food"],["🍛","curry and rice","food"],["🍜","steaming bowl","food"],["🍝","spaghetti","food"],["🍞","bread","food"],["🍟","french fries","food"],["🍠","roasted sweet potato","food"],["🍡","dango","food"],["🍢","oden","food"],["🍣","sushi","food"],["🍤","fried shrimp","food"],["🍥","fish cake with swirl design","food"],["🍦","soft ice cream","food"],["🍧","shaved ice","food"],["🍨","ice cream","food"],["🍩","doughnut","food"],["🍪","cookie","food"],["🍫","chocolate bar","food"],["🍬","candy","food"],["🍭","lollipop","food"],["🍮","custard","food"],["🍯","honey pot","food"],["🍰","shortcake","food"],["🍱","bento box","food"],["🍲","pot of food","food"],["🍳","cooking","food"],["🍴","fork and knife","food"],["🍵","teacup without handle","gestures"],["🍶","sake bottle and cup","food"],["🍷","wine glass","food"],["🍸","cocktail glass","food"],["🍹","tropical drink","food"],["🍺","beer mug","food"],["🍻","clinking beer mugs","food"],["🍼","baby bottle","food"],["🍽","fork and knife with plate","food"],["🍾","bottle with popping cork","food"],["🍿","popcorn","food"],["🎀","ribbon","objects"],["🎁","wrapped present","objects"],["🎂","birthday cake","objects"],["🎃","jack-o-lantern","objects"],["🎄","christmas tree","objects"],["🎅","father christmas","objects"],["🎆","fireworks","objects"],["🎇","firework sparkler","objects"],["🎈","balloon","objects"],["🎉","party popper","objects"],["🎊","confetti ball","objects"],["🎋","tanabata tree","objects"],["🎌","crossed flags","objects"],["🎍","pine decoration","objects"],["🎎","japanese dolls","objects"],["🎏","carp streamer","objects"],["🎐","wind chime","objects"],["🎑","moon viewing ceremony","objects"],["🎒","school satchel","objects"],["🎓","graduation cap","objects"],["🎔","heart with tip on the left","hearts"],["🎕","bouquet of flowers","objects"],["🎖","military medal","objects"],["🎗","reminder ribbon","objects"],["🎘","musical keyboard with jacks","objects"],["🎙","studio microphone","objects"],["🎚","level slider","objects"],["🎛","control knobs","objects"],["🎜","beamed ascending musical notes","objects"],["🎝","beamed descending musical notes","objects"],["🎞","film frames","objects"],["🎟","admission tickets","objects"],["🎠","carousel horse","objects"],["🎡","ferris wheel","objects"],["🎢","roller coaster","objects"],["🎣","fishing pole and fish","objects"],["🎤","microphone","objects"],["🎥","movie camera","objects"],["🎦","cinema","objects"],["🎧","headphone","objects"],["🎨","artist palette","objects"],["🎩","top hat","objects"],["🎪","circus tent","objects"],["🎫","ticket","objects"],["🎬","clapper board","objects"],["🎭","performing arts","objects"],["🎮","video game","objects"],["🎯","direct hit","objects"],["🎰","slot machine","objects"],["🎱","billiards","objects"],["🎲","game die","objects"],["🎳","bowling","objects"],["🎴","flower playing cards","objects"],["🎵","musical note","objects"],["🎶","multiple musical notes","objects"],["🎷","saxophone","objects"],["🎸","guitar","objects"],["🎹","musical keyboard","objects"],["🎺","trumpet","objects"],["🎻","violin","objects"],["🎼","musical score","objects"],["🎽","running shirt with sash","objects"],["🎾","tennis racquet and ball","objects"],["🎿","ski and ski boot","objects"],["🏀","basketball and hoop","objects"],["🏁","chequered flag","objects"],["🏂","snowboarder","objects"],["🏃","runner","objects"],["🏄","surfer","objects"],["🏅","sports medal","objects"],["🏆","trophy","objects"],["🏇","horse racing","objects"],["🏈","american football","objects"],["🏉","rugby football","objects"],["🏊","swimmer","objects"],["🏋","weight lifter","objects"],["🏌","golfer","objects"],["🏍","racing motorcycle","objects"],["🏎","racing car","objects"],["🏏","cricket bat and ball","objects"],["🏐","volleyball","objects"],["🏑","field hockey stick and ball","objects"],["🏒","ice hockey stick and puck","objects"],["🏓","table tennis paddle and ball","objects"],["🏔","snow capped mountain","travel"],["🏕","camping","travel"],["🏖","beach with umbrella","travel"],["🏗","building construction","travel"],["🏘","house buildings","travel"],["🏙","cityscape","travel"],["🏚","derelict house building","travel"],["🏛","classical building","travel"],["🏜","desert","travel"],["🏝","desert island","travel"],["🏞","national park","travel"],["🏟","stadium","travel"],["🏠","house building","travel"],["🏡","house with garden","travel"],["🏢","office building","travel"],["🏣","japanese post office","travel"],["🏤","european post office","travel"],["🏥","hospital","travel"],["🏦","bank","travel"],["🏧","automated teller machine","travel"],["🏨","hotel","travel"],["🏩","love hotel","travel"],["🏪","convenience store","travel"],["🏫","school","travel"],["🏬","department store","travel"],["🏭","factory","travel"],["🏮","izakaya lantern","travel"],["🏯","japanese castle","travel"],["🏰","european castle","travel"],["🏱","white pennant","travel"],["🏲","black pennant","travel"],["🏳","waving white flag","travel"],["🏴","waving black flag","travel"],["🏵","rosette","travel"],["🏶","black rosette","travel"],["🏷","label","travel"],["🏸","badminton racquet and shuttlecock","travel"],["🏹","bow and arrow","travel"],["🏺","amphora","travel"],["🐀","rat","animals"],["🐁","mouse","animals"],["🐂","ox","animals"],["🐃","water buffalo","animals"],["🐄","cow","animals"],["🐅","tiger","animals"],["🐆","leopard","animals"],["🐇","rabbit","animals"],["🐈","cat","animals"],["🐉","dragon","animals"],["🐊","crocodile","animals"],["🐋","whale","animals"],["🐌","snail","animals"],["🐍","snake","animals"],["🐎","horse","animals"],["🐏","ram","animals"],["🐐","goat","animals"],["🐑","sheep","animals"],["🐒","monkey","animals"],["🐓","rooster","animals"],["🐔","chicken","animals"],["🐕","dog","animals"],["🐖","pig","animals"],["🐗","boar","animals"],["🐘","elephant","animals"],["🐙","octopus","animals"],["🐚","spiral shell","animals"],["🐛","bug","animals"],["🐜","ant","animals"],["🐝","honeybee","animals"],["🐞","lady beetle","animals"],["🐟","fish","animals"],["🐠","tropical fish","animals"],["🐡","blowfish","animals"],["🐢","turtle","animals"],["🐣","hatching chick","animals"],["🐤","baby chick","animals"],["🐥","front-facing baby chick","animals"],["🐦","bird","animals"],["🐧","penguin","animals"],["🐨","koala","animals"],["🐩","poodle","animals"],["🐪","dromedary camel","animals"],["🐫","bactrian camel","animals"],["🐬","dolphin","animals"],["🐭","mouse face","animals"],["🐮","cow face","animals"],["🐯","tiger face","animals"],["🐰","rabbit face","animals"],["🐱","cat face","animals"],["🐲","dragon face","animals"],["🐳","spouting whale","animals"],["🐴","horse face","animals"],["🐵","monkey face","animals"],["🐶","dog face","animals"],["🐷","pig face","animals"],["🐸","frog face","animals"],["🐹","hamster face","animals"],["🐺","wolf face","animals"],["🐻","bear face","animals"],["🐼","panda face","animals"],["🐽","pig nose","animals"],["🐾","paw prints","animals"],["🐿","chipmunk","animals"],["👀","eyes","gestures"],["👁","eye","gestures"],["👂","ear","gestures"],["👃","nose","gestures"],["👄","mouth","gestures"],["👅","tongue","gestures"],["👆","white up pointing backhand index","gestures"],["👇","white down pointing backhand index","gestures"],["👈","white left pointing backhand index","gestures"],["👉","white right pointing backhand index","gestures"],["👊","fisted hand sign","gestures"],["👋","waving hand sign","gestures"],["👌","ok hand sign","gestures"],["👍","thumbs up sign","gestures"],["👎","thumbs down sign","gestures"],["👏","clapping hands sign","gestures"],["👐","open hands sign","gestures"],["👑","crown","objects"],["👒","womans hat","objects"],["👓","eyeglasses","objects"],["👔","necktie","objects"],["👕","t-shirt","objects"],["👖","jeans","objects"],["👗","dress","objects"],["👘","kimono","objects"],["👙","bikini","objects"],["👚","womans clothes","objects"],["👛","purse","objects"],["👜","handbag","gestures"],["👝","pouch","objects"],["👞","mans shoe","objects"],["👟","athletic shoe","objects"],["👠","high-heeled shoe","objects"],["👡","womans sandal","objects"],["👢","womans boots","objects"],["👣","footprints","objects"],["👤","bust in silhouette","objects"],["👥","busts in silhouette","objects"],["👦","boy","gestures"],["👧","girl","gestures"],["👨","man","gestures"],["👩","woman","gestures"],["👪","family","gestures"],["👫","man and woman holding hands","gestures"],["👬","two men holding hands","gestures"],["👭","two women holding hands","gestures"],["👮","police officer","gestures"],["👯","woman with bunny ears","gestures"],["👰","bride with veil","gestures"],["👱","person with blond hair","gestures"],["👲","man with gua pi mao","gestures"],["👳","man with turban","gestures"],["👴","older man","gestures"],["👵","older woman","gestures"],["👶","baby","gestures"],["👷","construction worker","gestures"],["👸","princess","gestures"],["👹","japanese ogre","gestures"],["👺","japanese goblin","gestures"],["👻","ghost","gestures"],["👼","baby angel","gestures"],["👽","extraterrestrial alien","gestures"],["👾","alien monster","gestures"],["👿","imp","gestures"],["💀","skull","gestures"],["💁","information desk person","gestures"],["💂","guardsman","gestures"],["💃","dancer","gestures"],["💄","lipstick","gestures"],["💅","nail polish","gestures"],["💆","face massage","gestures"],["💇","haircut","gestures"],["💈","barber pole","objects"],["💉","syringe","objects"],["💊","pill","objects"],["💋","kiss mark","objects"],["💌","love letter","objects"],["💍","ring","objects"],["💎","gem stone","objects"],["💏","kiss","objects"],["💐","bouquet","objects"],["💑","couple with heart","hearts"],["💒","wedding","objects"],["💓","beating heart","hearts"],["💔","broken heart","hearts"],["💕","two hearts","hearts"],["💖","sparkling heart","hearts"],["💗","growing heart","hearts"],["💘","heart with arrow","hearts"],["💙","blue heart","hearts"],["💚","green heart","hearts"],["💛","yellow heart","hearts"],["💜","purple heart","hearts"],["💝","heart with ribbon","hearts"],["💞","revolving hearts","hearts"],["💟","heart decoration","hearts"],["💠","diamond shape with a dot inside","objects"],["💡","electric light bulb","objects"],["💢","anger symbol","objects"],["💣","bomb","objects"],["💤","sleeping symbol","objects"],["💥","collision symbol","objects"],["💦","splashing sweat symbol","objects"],["💧","droplet","objects"],["💨","dash symbol","objects"],["💩","pile of poo","objects"],["💪","flexed biceps","objects"],["💫","dizzy symbol","objects"],["💬","speech balloon","objects"],["💭","thought balloon","objects"],["💮","white flower","objects"],["💯","hundred points symbol","objects"],["💰","money bag","objects"],["💱","currency exchange","objects"],["💲","heavy dollar sign","objects"],["💳","credit card","objects"],["💴","banknote with yen sign","objects"],["💵","banknote with dollar sign","objects"],["💶","banknote with euro sign","objects"],["💷","banknote with pound sign","objects"],["💸","money with wings","objects"],["💹","chart with upwards trend and yen sign","objects"],["💺","seat","objects"],["💻","personal computer","objects"],["💼","briefcase","objects"],["💽","minidisc","objects"],["💾","floppy disk","objects"],["💿","optical disc","objects"],["📀","dvd","objects"],["📁","file folder","objects"],["📂","open file folder","objects"],["📃","page with curl","objects"],["📄","page facing up","objects"],["📅","calendar","objects"],["📆","tear-off calendar","objects"],["📇","card index","objects"],["📈","chart with upwards trend","objects"],["📉","chart with downwards trend","objects"],["📊","bar chart","objects"],["📋","clipboard","objects"],["📌","pushpin","objects"],["📍","round pushpin","objects"],["📎","paperclip","objects"],["📏","straight ruler","objects"],["📐","triangular ruler","objects"],["📑","bookmark tabs","objects"],["📒","ledger","objects"],["📓","notebook","objects"],["📔","notebook with decorative cover","objects"],["📕","closed book","objects"],["📖","open book","objects"],["📗","green book","objects"],["📘","blue book","objects"],["📙","orange book","objects"],["📚","books","objects"],["📛","name badge","objects"],["📜","scroll","objects"],["📝","memo","objects"],["📞","telephone receiver","objects"],["📟","pager","objects"],["📠","fax machine","objects"],["📡","satellite antenna","objects"],["📢","public address loudspeaker","objects"],["📣","cheering megaphone","objects"],["📤","outbox tray","objects"],["📥","inbox tray","objects"],["📦","package","objects"],["📧","e-mail symbol","objects"],["📨","incoming envelope","objects"],["📩","envelope with downwards arrow above","objects"],["📪","closed mailbox with lowered flag","objects"],["📫","closed mailbox with raised flag","objects"],["📬","open mailbox with raised flag","objects"],["📭","open mailbox with lowered flag","objects"],["📮","postbox","objects"],["📯","postal horn","objects"],["📰","newspaper","objects"],["📱","mobile phone","objects"],["📲","mobile phone with rightwards arrow at left","objects"],["📳","vibration mode","objects"],["📴","mobile phone off","objects"],["📵","no mobile phones","objects"],["📶","antenna with bars","objects"],["📷","camera","objects"],["📸","camera with flash","objects"],["📹","video camera","objects"],["📺","television","objects"],["📻","radio","objects"],["📼","videocassette","objects"],["📽","film projector","objects"],["📾","portable stereo","objects"],["📿","prayer beads","objects"],["🔀","twisted rightwards arrows","objects"],["🔁","clockwise rightwards and leftwards open circle arrows","objects"],["🔂","clockwise rightwards and leftwards open circle arrows with circled one overlay","objects"],["🔃","clockwise downwards and upwards open circle arrows","objects"],["🔄","anticlockwise downwards and upwards open circle arrows","objects"],["🔅","low brightness symbol","objects"],["🔆","high brightness symbol","objects"],["🔇","speaker with cancellation stroke","objects"],["🔈","speaker","objects"],["🔉","speaker with one sound wave","objects"],["🔊","speaker with three sound waves","objects"],["🔋","battery","objects"],["🔌","electric plug","objects"],["🔍","left-pointing magnifying glass","objects"],["🔎","right-pointing magnifying glass","objects"],["🔏","lock with ink pen","objects"],["🔐","closed lock with key","objects"],["🔑","key","objects"],["🔒","lock","objects"],["🔓","open lock","objects"],["🔔","bell","objects"],["🔕","bell with cancellation stroke","objects"],["🔖","bookmark","objects"],["🔗","link symbol","objects"],["🔘","radio button","objects"],["🔙","back with leftwards arrow above","objects"],["🔚","end with leftwards arrow above","objects"],["🔛","on with exclamation mark with left right arrow above","objects"],["🔜","soon with rightwards arrow above","objects"],["🔝","top with upwards arrow above","objects"],["🔞","no one under eighteen symbol","objects"],["🔟","keycap ten","objects"],["🔠","input symbol for latin capital letters","objects"],["🔡","input symbol for latin small letters","objects"],["🔢","input symbol for numbers","objects"],["🔣","input symbol for symbols","objects"],["🔤","input symbol for latin letters","objects"],["🔥","fire","objects"],["🔦","electric torch","objects"],["🔧","wrench","objects"],["🔨","hammer","objects"],["🔩","nut and bolt","objects"],["🔪","hocho","objects"],["🔫","pistol","objects"],["🔬","microscope","objects"],["🔭","telescope","objects"],["🔮","crystal ball","objects"],["🔯","six pointed star with middle dot","objects"],["🔰","japanese symbol for beginner","objects"],["🔱","trident emblem","objects"],["🔲","black square button","objects"],["🔳","white square button","objects"],["🔴","large red circle","objects"],["🔵","large blue circle","objects"],["🔶","large orange diamond","objects"],["🔷","large blue diamond","objects"],["🔸","small orange diamond","objects"],["🔹","small blue diamond","objects"],["🔺","up-pointing red triangle","objects"],["🔻","down-pointing red triangle","objects"],["🔼","up-pointing small red triangle","objects"],["🔽","down-pointing small red triangle","objects"],["🔾","lower right shadowed white circle","objects"],["🔿","upper right shadowed white circle","objects"],["🕀","circled cross pommee","objects"],["🕁","cross pommee with half-circle below","objects"],["🕂","cross pommee","objects"],["🕃","notched left semicircle with three dots","objects"],["🕄","notched right semicircle with three dots","objects"],["🕅","symbol for marks chapter","objects"],["🕆","white latin cross","objects"],["🕇","heavy latin cross","objects"],["🕈","celtic cross","objects"],["🕉","om symbol","objects"],["🕊","dove of peace","objects"],["🕋","kaaba","objects"],["🕌","mosque","objects"],["🕍","synagogue","objects"],["🕎","menorah with nine branches","objects"],["🕏","bowl of hygieia","objects"],["🕐","clock face one oclock","objects"],["🕑","clock face two oclock","objects"],["🕒","clock face three oclock","objects"],["🕓","clock face four oclock","objects"],["🕔","clock face five oclock","objects"],["🕕","clock face six oclock","objects"],["🕖","clock face seven oclock","objects"],["🕗","clock face eight oclock","objects"],["🕘","clock face nine oclock","objects"],["🕙","clock face ten oclock","objects"],["🕚","clock face eleven oclock","objects"],["🕛","clock face twelve oclock","objects"],["🕜","clock face one-thirty","objects"],["🕝","clock face two-thirty","objects"],["🕞","clock face three-thirty","objects"],["🕟","clock face four-thirty","objects"],["🕠","clock face five-thirty","objects"],["🕡","clock face six-thirty","objects"],["🕢","clock face seven-thirty","objects"],["🕣","clock face eight-thirty","objects"],["🕤","clock face nine-thirty","objects"],["🕥","clock face ten-thirty","objects"],["🕦","clock face eleven-thirty","objects"],["🕧","clock face twelve-thirty","objects"],["🕨","right speaker","objects"],["🕩","right speaker with one sound wave","objects"],["🕪","right speaker with three sound waves","objects"],["🕫","bullhorn","objects"],["🕬","bullhorn with sound waves","objects"],["🕭","ringing bell","objects"],["🕮","book","objects"],["🕯","candle","objects"],["🕰","mantelpiece clock","objects"],["🕱","black skull and crossbones","objects"],["🕲","no piracy","objects"],["🕳","hole","objects"],["🕴","man in business suit levitating","objects"],["🕵","sleuth or spy","objects"],["🕶","dark sunglasses","objects"],["🕷","spider","objects"],["🕸","spider web","objects"],["🕹","joystick","objects"],["🕺","man dancing","objects"],["🕻","left hand telephone receiver","gestures"],["🕼","telephone receiver with page","objects"],["🕽","right hand telephone receiver","gestures"],["🕾","white touchtone telephone","objects"],["🕿","black touchtone telephone","objects"],["🖀","telephone on top of modem","objects"],["🖁","clamshell mobile phone","objects"],["🖂","back of envelope","objects"],["🖃","stamped envelope","objects"],["🖄","envelope with lightning","objects"],["🖅","flying envelope","objects"],["🖆","pen over stamped envelope","objects"],["🖇","linked paperclips","objects"],["🖈","black pushpin","objects"],["🖉","lower left pencil","objects"],["🖊","lower left ballpoint pen","objects"],["🖋","lower left fountain pen","objects"],["🖌","lower left paintbrush","objects"],["🖍","lower left crayon","objects"],["🖎","left writing hand","gestures"],["🖏","turned ok hand sign","gestures"],["🖐","raised hand with fingers splayed","gestures"],["🖑","reversed raised hand with fingers splayed","gestures"],["🖒","reversed thumbs up sign","gestures"],["🖓","reversed thumbs down sign","gestures"],["🖔","reversed victory hand","gestures"],["🖕","reversed hand with middle finger extended","gestures"],["🖖","raised hand with part between middle and ring fingers","gestures"],["🖗","white down pointing left hand index","gestures"],["🖘","sideways white left pointing index","objects"],["🖙","sideways white right pointing index","objects"],["🖚","sideways black left pointing index","objects"],["🖛","sideways black right pointing index","objects"],["🖜","black left pointing backhand index","gestures"],["🖝","black right pointing backhand index","gestures"],["🖞","sideways white up pointing index","objects"],["🖟","sideways white down pointing index","objects"],["🖠","sideways black up pointing index","objects"],["🖡","sideways black down pointing index","objects"],["🖢","black up pointing backhand index","gestures"],["🖣","black down pointing backhand index","gestures"],["🖤","black heart","hearts"],["🖥","desktop computer","objects"],["🖦","keyboard and mouse","objects"],["🖧","three networked computers","objects"],["🖨","printer","objects"],["🖩","pocket calculator","objects"],["🖪","black hard shell floppy disk","objects"],["🖫","white hard shell floppy disk","objects"],["🖬","soft shell floppy disk","objects"],["🖭","tape cartridge","objects"],["🖮","wired keyboard","objects"],["🖯","one button mouse","objects"],["🖰","two button mouse","objects"],["🖱","three button mouse","objects"],["🖲","trackball","objects"],["🖳","old personal computer","objects"],["🖴","hard disk","objects"],["🖵","screen","objects"],["🖶","printer icon","objects"],["🖷","fax icon","objects"],["🖸","optical disc icon","objects"],["🖹","document with text","objects"],["🖺","document with text and picture","objects"],["🖻","document with picture","objects"],["🖼","frame with picture","objects"],["🖽","frame with tiles","objects"],["🖾","frame with an x","objects"],["🖿","black folder","objects"],["🗀","folder","objects"],["🗁","open folder","objects"],["🗂","card index dividers","objects"],["🗃","card file box","objects"],["🗄","file cabinet","objects"],["🗅","empty note","objects"],["🗆","empty note page","objects"],["🗇","empty note pad","objects"],["🗈","note","objects"],["🗉","note page","objects"],["🗊","note pad","objects"],["🗋","empty document","objects"],["🗌","empty page","objects"],["🗍","empty pages","objects"],["🗎","document","objects"],["🗏","page","objects"],["🗐","pages","objects"],["🗑","wastebasket","objects"],["🗒","spiral note pad","objects"],["🗓","spiral calendar pad","objects"],["🗔","desktop window","objects"],["🗕","minimize","objects"],["🗖","maximize","objects"],["🗗","overlap","objects"],["🗘","clockwise right and left semicircle arrows","objects"],["🗙","cancellation x","objects"],["🗚","increase font size symbol","objects"],["🗛","decrease font size symbol","objects"],["🗜","compression","objects"],["🗝","old key","objects"],["🗞","rolled-up newspaper","objects"],["🗟","page with circled text","objects"],["🗠","stock chart","objects"],["🗡","dagger knife","objects"],["🗢","lips","objects"],["🗣","speaking head in silhouette","objects"],["🗤","three rays above","objects"],["🗥","three rays below","objects"],["🗦","three rays left","objects"],["🗧","three rays right","objects"],["🗨","left speech bubble","objects"],["🗩","right speech bubble","objects"],["🗪","two speech bubbles","objects"],["🗫","three speech bubbles","objects"],["🗬","left thought bubble","objects"],["🗭","right thought bubble","objects"],["🗮","left anger bubble","objects"],["🗯","right anger bubble","objects"],["🗰","mood bubble","objects"],["🗱","lightning mood bubble","objects"],["🗲","lightning mood","objects"],["🗳","ballot box with ballot","objects"],["🗴","ballot script x","objects"],["🗵","ballot box with script x","objects"],["🗶","ballot bold script x","objects"],["🗷","ballot box with bold script x","objects"],["🗸","light check mark","objects"],["🗹","ballot box with bold check","objects"],["🗺","world map","objects"],["🗻","mount fuji","objects"],["🗼","tokyo tower","objects"],["🗽","statue of liberty","objects"],["🗾","silhouette of japan","objects"],["🗿","moyai","objects"],["🚀","rocket","travel"],["🚁","helicopter","travel"],["🚂","steam locomotive","travel"],["🚃","railway car","travel"],["🚄","high-speed train","travel"],["🚅","high-speed train with bullet nose","travel"],["🚆","train","travel"],["🚇","metro","travel"],["🚈","light rail","travel"],["🚉","station","travel"],["🚊","tram","travel"],["🚋","tram car","travel"],["🚌","bus","travel"],["🚍","oncoming bus","travel"],["🚎","trolleybus","travel"],["🚏","bus stop","travel"],["🚐","minibus","travel"],["🚑","ambulance","travel"],["🚒","fire engine","travel"],["🚓","police car","travel"],["🚔","oncoming police car","travel"],["🚕","taxi","travel"],["🚖","oncoming taxi","travel"],["🚗","automobile","travel"],["🚘","oncoming automobile","travel"],["🚙","recreational vehicle","travel"],["🚚","delivery truck","travel"],["🚛","articulated lorry","travel"],["🚜","tractor","travel"],["🚝","monorail","travel"],["🚞","mountain railway","travel"],["🚟","suspension railway","travel"],["🚠","mountain cableway","travel"],["🚡","aerial tramway","travel"],["🚢","ship","travel"],["🚣","rowboat","travel"],["🚤","speedboat","travel"],["🚥","horizontal traffic light","travel"],["🚦","vertical traffic light","travel"],["🚧","construction sign","travel"],["🚨","police cars revolving light","travel"],["🚩","triangular flag on post","travel"],["🚪","door","travel"],["🚫","no entry sign","travel"],["🚬","smoking symbol","travel"],["🚭","no smoking symbol","travel"],["🚮","put litter in its place symbol","travel"],["🚯","do not litter symbol","travel"],["🚰","potable water symbol","travel"],["🚱","non-potable water symbol","travel"],["🚲","bicycle","travel"],["🚳","no bicycles","travel"],["🚴","bicyclist","travel"],["🚵","mountain bicyclist","travel"],["🚶","pedestrian","travel"],["🚷","no pedestrians","travel"],["🚸","children crossing","travel"],["🚹","mens symbol","travel"],["🚺","womens symbol","travel"],["🚻","restroom","travel"],["🚼","baby symbol","travel"],["🚽","toilet","travel"],["🚾","water closet","travel"],["🚿","shower","travel"],["🛀","bath","travel"],["🛁","bathtub","travel"],["🛂","passport control","travel"],["🛃","customs","travel"],["🛄","baggage claim","travel"],["🛅","left luggage","travel"],["🛆","triangle with rounded corners","travel"],["🛇","prohibited sign","travel"],["🛈","circled information source","travel"],["🛉","boys symbol","travel"],["🛊","girls symbol","travel"],["🛋","couch and lamp","travel"],["🛌","sleeping accommodation","travel"],["🛍","shopping bags","travel"],["🛎","bellhop bell","travel"],["🛏","bed","travel"],["🛐","place of worship","travel"],["🛑","octagonal sign","travel"],["🛒","shopping trolley","travel"],["🛓","stupa","travel"],["🛔","pagoda","travel"],["🛕","hindu temple","travel"],["🛖","hut","travel"],["🛗","elevator","travel"],["🛜","wireless","travel"],["🛝","playground slide","travel"],["🛞","wheel","travel"],["🛟","ring buoy","travel"],["🛠","hammer and wrench","travel"],["🛡","shield","travel"],["🛢","oil drum","travel"],["🛣","motorway","travel"],["🛤","railway track","travel"],["🛥","motor boat","travel"],["🛦","up-pointing military airplane","travel"],["🛧","up-pointing airplane","travel"],["🛨","up-pointing small airplane","travel"],["🛩","small airplane","travel"],["🛪","northeast-pointing airplane","travel"],["🛫","airplane departure","travel"],["🛬","airplane arriving","travel"],["🛰","satellite","travel"],["🛱","oncoming fire engine","travel"],["🛲","diesel locomotive","travel"],["🛳","passenger ship","travel"],["🛴","scooter","travel"],["🛵","motor scooter","travel"],["🛶","canoe","travel"],["🛷","sled","travel"],["🛸","flying saucer","travel"],["🛹","skateboard","travel"],["🛺","auto rickshaw","travel"],["🛻","pickup truck","travel"],["🛼","roller skate","travel"],["🩰","ballet shoes","objects"],["🩱","one-piece swimsuit","objects"],["🩲","briefs","objects"],["🩳","shorts","objects"],["🩴","thong sandal","objects"],["🩵","light blue heart","hearts"],["🩶","grey heart","hearts"],["🩷","pink heart","hearts"],["🩸","drop of blood","objects"],["🩹","adhesive bandage","objects"],["🩺","stethoscope","objects"],["🩻","x-ray","objects"],["🩼","crutch","objects"],["🪀","yo-yo","objects"],["🪁","kite","objects"],["🪂","parachute","objects"],["🪃","boomerang","objects"],["🪄","magic wand","objects"],["🪅","pinata","objects"],["🪆","nesting dolls","objects"],["🪇","maracas","objects"],["🪈","flute","objects"],["🪐","ringed planet","objects"],["🪑","chair","objects"],["🪒","razor","objects"],["🪓","axe","objects"],["🪔","diya lamp","objects"],["🪕","banjo","objects"],["🪖","military helmet","objects"],["🪗","accordion","objects"],["🪘","long drum","objects"],["🪙","coin","objects"],["🪚","carpentry saw","objects"],["🪛","screwdriver","objects"],["🪜","ladder","objects"],["🪝","hook","objects"],["🪞","mirror","objects"],["🪟","window","objects"],["🪠","plunger","objects"],["🪡","sewing needle","objects"],["🪢","knot","objects"],["🪣","bucket","objects"],["🪤","mouse trap","objects"],["🪥","toothbrush","objects"],["🪦","headstone","objects"],["🪧","placard","objects"],["🪨","rock","objects"],["🪩","mirror ball","objects"],["🪪","identification card","objects"],["🪫","low battery","objects"],["🪬","hamsa","objects"],["🪭","folding hand fan","gestures"],["🪮","hair pick","objects"],["🪯","khanda","gestures"],["🪰","fly","objects"],["🪱","worm","objects"],["🪲","beetle","objects"],["🪳","cockroach","objects"],["🪴","potted plant","objects"],["🪵","wood","objects"],["🪶","feather","objects"],["🪷","lotus","objects"],["🪸","coral","objects"],["🪹","empty nest","objects"],["🪺","nest with eggs","objects"],["🪻","hyacinth","objects"],["🪼","jellyfish","objects"],["🪽","wing","objects"],["🪿","goose","objects"],["🫀","anatomical heart","hearts"],["🫁","lungs","objects"],["🫂","people hugging","objects"],["🫃","pregnant man","objects"],["🫄","pregnant person","objects"],["🫅","person with crown","objects"],["🫎","moose","objects"],["🫏","donkey","objects"],["🫐","blueberries","food"],["🫑","bell pepper","food"],["🫒","olive","food"],["🫓","flatbread","food"],["🫔","tamale","food"],["🫕","fondue","food"],["🫖","teapot","food"],["🫗","pouring liquid","food"],["🫘","beans","food"],["🫙","jar","food"],["🫚","ginger root","objects"],["🫛","pea pod","objects"],["🫠","melting face","objects"],["🫡","saluting face","objects"],["🫢","face with open eyes and hand over mouth","gestures"],["🫣","face with peeking eye","objects"],["🫤","face with diagonal mouth","objects"],["🫥","dotted line face","objects"],["🫦","biting lip","objects"],["🫧","bubbles","objects"],["🫨","shaking face","objects"],["🫰","hand with index finger and thumb crossed","gestures"],["🫱","rightwards hand","gestures"],["🫲","leftwards hand","gestures"],["🫳","palm down hand","gestures"],["🫴","palm up hand","gestures"],["🫵","index pointing at the viewer","objects"],["🫶","heart hands","hearts"],["🫷","leftwards pushing hand","gestures"],["🫸","rightwards pushing hand","gestures"],["☀️","black sun with rays","symbols"],["☁️","cloud","symbols"],["☂️","umbrella","symbols"],["☃️","snowman","symbols"],["☄️","comet","symbols"],["★️","black star","symbols"],["☆️","white star","symbols"],["☇️","lightning","symbols"],["☈️","thunderstorm","symbols"],["☉️","sun","symbols"],["☊️","ascending node","symbols"],["☋️","descending node","symbols"],["☌️","conjunction","symbols"],["☍️","opposition","symbols"],["☎️","black telephone","symbols"],["☏️","white telephone","symbols"],["☐️","ballot box","symbols"],["☑️","ballot box with check","symbols"],["☒️","ballot box with x","symbols"],["☓️","saltire","symbols"],["☔️","umbrella with rain drops","symbols"],["☕️","hot beverage","symbols"],["☖️","white shogi piece","symbols"],["☗️","black shogi piece","symbols"],["☘️","shamrock","symbols"],["☙️","reversed rotated floral heart bullet","hearts"],["☚️","black left pointing index","symbols"],["☛️","black right pointing index","symbols"],["☜️","white left pointing index","symbols"],["☝️","white up pointing index","symbols"],["☞️","white right pointing index","symbols"],["☟️","white down pointing index","symbols"],["☠️","skull and crossbones","symbols"],["☡️","caution sign","symbols"],["☢️","radioactive sign","symbols"],["☣️","biohazard sign","symbols"],["☤️","caduceus","symbols"],["☥️","ankh","symbols"],["☦️","orthodox cross","symbols"],["☧️","chi rho","symbols"],["☨️","cross of lorraine","symbols"],["☩️","cross of jerusalem","symbols"],["☪️","star and crescent","symbols"],["☫️","farsi symbol","symbols"],["☬️","adi shakti","symbols"],["☭️","hammer and sickle","symbols"],["☮️","peace symbol","symbols"],["☯️","yin yang","symbols"],["☰️","trigram for heaven","symbols"],["☱️","trigram for lake","symbols"],["☲️","trigram for fire","symbols"],["☳️","trigram for thunder","symbols"],["☴️","trigram for wind","symbols"],["☵️","trigram for water","symbols"],["☶️","trigram for mountain","symbols"],["☷️","trigram for earth","symbols"],["☸️","wheel of dharma","symbols"],["☹️","white frowning face","smileys"],["☺️","white smiling face","smileys"],["☻️","black smiling face","symbols"],["☼️","white sun with rays","symbols"],["☽️","first quarter moon","symbols"],["☾️","last quarter moon","symbols"],["☿️","mercury","symbols"],["♀️","female sign","symbols"],["♁️","earth","symbols"],["♂️","male sign","symbols"],["♃️","jupiter","symbols"],["♄️","saturn","symbols"],["♅️","uranus","symbols"],["♆️","neptune","symbols"],["♇️","pluto","symbols"],["♈️","aries","symbols"],["♉️","taurus","symbols"],["♊️","gemini","symbols"],["♋️","cancer","symbols"],["♌️","leo","symbols"],["♍️","virgo","symbols"],["♎️","libra","symbols"],["♏️","scorpius","symbols"],["♐️","sagittarius","symbols"],["♑️","capricorn","symbols"],["♒️","aquarius","symbols"],["♓️","pisces","symbols"],["♔️","white chess king","symbols"],["♕️","white chess queen","symbols"],["♖️","white chess rook","symbols"],["♗️","white chess bishop","symbols"],["♘️","white chess knight","symbols"],["♙️","white chess pawn","symbols"],["♚️","black chess king","symbols"],["♛️","black chess queen","symbols"],["♜️","black chess rook","symbols"],["♝️","black chess bishop","symbols"],["♞️","black chess knight","symbols"],["♟️","black chess pawn","symbols"],["♠️","black spade suit","symbols"],["♡️","white heart suit","hearts"],["♢️","white diamond suit","symbols"],["♣️","black club suit","symbols"],["♤️","white spade suit","symbols"],["♥️","black heart suit","hearts"],["♦️","black diamond suit","symbols"],["♧️","white club suit","symbols"],["♨️","hot springs","symbols"],["♩️","quarter note","symbols"],["♪️","eighth note","symbols"],["♫️","beamed eighth notes","symbols"],["♬️","beamed sixteenth notes","symbols"],["♭️","music flat sign","symbols"],["♮️","music natural sign","symbols"],["♯️","music sharp sign","symbols"],["♰️","west syriac cross","symbols"],["♱️","east syriac cross","symbols"],["♲️","universal recycling symbol","symbols"],["♳️","recycling symbol for type-1 plastics","symbols"],["♴️","recycling symbol for type-2 plastics","symbols"],["♵️","recycling symbol for type-3 plastics","symbols"],["♶️","recycling symbol for type-4 plastics","symbols"],["♷️","recycling symbol for type-5 plastics","symbols"],["♸️","recycling symbol for type-6 plastics","symbols"],["♹️","recycling symbol for type-7 plastics","symbols"],["♺️","recycling symbol for generic materials","symbols"],["♻️","black universal recycling symbol","symbols"],["♼️","recycled paper symbol","symbols"],["♽️","partially-recycled paper symbol","symbols"],["♾️","permanent paper sign","symbols"],["♿️","wheelchair symbol","symbols"],["⚀️","die face-1","symbols"],["⚁️","die face-2","symbols"],["⚂️","die face-3","symbols"],["⚃️","die face-4","symbols"],["⚄️","die face-5","symbols"],["⚅️","die face-6","symbols"],["⚆️","white circle with dot right","symbols"],["⚇️","white circle with two dots","symbols"],["⚈️","black circle with white dot right","symbols"],["⚉️","black circle with two white dots","symbols"],["⚊️","monogram for yang","symbols"],["⚋️","monogram for yin","symbols"],["⚌️","digram for greater yang","symbols"],["⚍️","digram for lesser yin","symbols"],["⚎️","digram for lesser yang","symbols"],["⚏️","digram for greater yin","symbols"],["⚐️","white flag","symbols"],["⚑️","black flag","symbols"],["⚒️","hammer and pick","symbols"],["⚓️","anchor","symbols"],["⚔️","crossed swords","symbols"],["⚕️","staff of aesculapius","symbols"],["⚖️","scales","symbols"],["⚗️","alembic","symbols"],["⚘️","flower","symbols"],["⚙️","gear","symbols"],["⚚️","staff of hermes","symbols"],["⚛️","atom symbol","symbols"],["⚜️","fleur-de-lis","symbols"],["⚝️","outlined white star","symbols"],["⚞️","three lines converging right","symbols"],["⚟️","three lines converging left","symbols"],["⚠️","warning sign","symbols"],["⚡️","high voltage sign","symbols"],["⚢️","doubled female sign","symbols"],["⚣️","doubled male sign","symbols"],["⚤️","interlocked female and male sign","symbols"],["⚥️","male and female sign","symbols"],["⚦️","male with stroke sign","symbols"],["⚧️","male with stroke and male and female sign","symbols"],["⚨️","vertical male with stroke sign","symbols"],["⚩️","horizontal male with stroke sign","symbols"],["⚪️","medium white circle","symbols"],["⚫️","medium black circle","symbols"],["⚬️","medium small white circle","symbols"],["⚭️","marriage symbol","symbols"],["⚮️","divorce symbol","symbols"],["⚯️","unmarried partnership symbol","symbols"],["⚰️","coffin","symbols"],["⚱️","funeral urn","symbols"],["⚲️","neuter","symbols"],["⚳️","ceres","symbols"],["⚴️","pallas","symbols"],["⚵️","juno","symbols"],["⚶️","vesta","symbols"],["⚷️","chiron","symbols"],["⚸️","black moon lilith","symbols"],["⚹️","sextile","symbols"],["⚺️","semisextile","symbols"],["⚻️","quincunx","symbols"],["⚼️","sesquiquadrate","symbols"],["⚽️","soccer ball","symbols"],["⚾️","baseball","symbols"],["⚿️","squared key","symbols"],["⛀️","white draughts man","symbols"],["⛁️","white draughts king","symbols"],["⛂️","black draughts man","symbols"],["⛃️","black draughts king","symbols"],["⛄️","snowman without snow","symbols"],["⛅️","sun behind cloud","symbols"],["⛆️","rain","symbols"],["⛇️","black snowman","symbols"],["⛈️","thunder cloud and rain","symbols"],["⛉️","turned white shogi piece","symbols"],["⛊️","turned black shogi piece","symbols"],["⛋️","white diamond in square","symbols"],["⛌️","crossing lanes","symbols"],["⛍️","disabled car","symbols"],["⛎️","ophiuchus","symbols"],["⛏️","pick","symbols"],["⛐️","car sliding","symbols"],["⛑️","helmet with white cross","symbols"],["⛒️","circled crossing lanes","symbols"],["⛓️","chains","symbols"],["⛔️","no entry","symbols"],["⛕️","alternate one-way left way traffic","symbols"],["⛖️","black two-way left way traffic","symbols"],["⛗️","white two-way left way traffic","symbols"],["⛘️","black left lane merge","symbols"],["⛙️","white left lane merge","symbols"],["⛚️","drive slow sign","symbols"],["⛛️","heavy white down-pointing triangle","symbols"],["⛜️","left closed entry","symbols"],["⛝️","squared saltire","symbols"],["⛞️","falling diagonal in white circle in black square","symbols"],["⛟️","black truck","symbols"],["⛠️","restricted left entry-1","symbols"],["⛡️","restricted left entry-2","symbols"],["⛢️","astronomical symbol for uranus","symbols"],["⛣️","heavy circle with stroke and two dots above","symbols"],["⛤️","pentagram","symbols"],["⛥️","right-handed interlaced pentagram","gestures"],["⛦️","left-handed interlaced pentagram","gestures"],["⛧️","inverted pentagram","symbols"],["⛨️","black cross on shield","symbols"],["⛩️","shinto shrine","symbols"],["⛪️","church","symbols"],["⛫️","castle","symbols"],["⛬️","historic site","symbols"],["⛭️","gear without hub","symbols"],["⛮️","gear with handles","gestures"],["⛯️","map symbol for lighthouse","symbols"],["⛰️","mountain","symbols"],["⛱️","umbrella on ground","symbols"],["⛲️","fountain","symbols"],["⛳️","flag in hole","symbols"],["⛴️","ferry","symbols"],["⛵️","sailboat","symbols"],["⛶️","square four corners","symbols"],["⛷️","skier","symbols"],["⛸️","ice skate","symbols"],["⛹️","person with ball","symbols"],["⛺️","tent","symbols"],["⛻️","japanese bank symbol","symbols"],["⛼️","headstone graveyard symbol","symbols"],["⛽️","fuel pump","symbols"],["⛾️","cup on black square","symbols"],["⛿️","white flag with horizontal middle black stripe","symbols"],["✀️","black safety scissors","symbols"],["✁️","upper blade scissors","symbols"],["✂️","black scissors","symbols"],["✃️","lower blade scissors","symbols"],["✄️","white scissors","symbols"],["✅️","white heavy check mark","symbols"],["✆️","telephone location sign","symbols"],["✇️","tape drive","symbols"],["✈️","airplane","symbols"],["✉️","envelope","symbols"],["✊️","raised fist","gestures"],["✋️","raised hand","gestures"],["✌️","victory hand","gestures"],["✍️","writing hand","gestures"],["✎️","lower right pencil","symbols"],["✏️","pencil","symbols"],["✐️","upper right pencil","symbols"],["✑️","white nib","symbols"],["✒️","black nib","symbols"],["✓️","check mark","symbols"],["✔️","heavy check mark","symbols"],["✕️","multiplication x","symbols"],["✖️","heavy multiplication x","symbols"],["✗️","ballot x","symbols"],["✘️","heavy ballot x","symbols"],["✙️","outlined greek cross","symbols"],["✚️","heavy greek cross","symbols"],["✛️","open centre cross","symbols"],["✜️","heavy open centre cross","symbols"],["✝️","latin cross","symbols"],["✞️","shadowed white latin cross","symbols"],["✟️","outlined latin cross","symbols"],["✠️","maltese cross","symbols"],["✡️","star of david","symbols"],["✢️","four teardrop-spoked asterisk","symbols"],["✣️","four balloon-spoked asterisk","symbols"],["✤️","heavy four balloon-spoked asterisk","symbols"],["✥️","four club-spoked asterisk","symbols"],["✦️","black four pointed star","symbols"],["✧️","white four pointed star","symbols"],["✨️","sparkles","symbols"],["✩️","stress outlined white star","symbols"],["✪️","circled white star","symbols"],["✫️","open centre black star","symbols"],["✬️","black centre white star","symbols"],["✭️","outlined black star","symbols"],["✮️","heavy outlined black star","symbols"],["✯️","pinwheel star","symbols"],["✰️","shadowed white star","symbols"],["✱️","heavy asterisk","symbols"],["✲️","open centre asterisk","symbols"],["✳️","eight spoked asterisk","symbols"],["✴️","eight pointed black star","symbols"],["✵️","eight pointed pinwheel star","symbols"],["✶️","six pointed black star","symbols"],["✷️","eight pointed rectilinear black star","symbols"],["✸️","heavy eight pointed rectilinear black star","symbols"],["✹️","twelve pointed black star","symbols"],["✺️","sixteen pointed asterisk","symbols"],["✻️","teardrop-spoked asterisk","symbols"],["✼️","open centre teardrop-spoked asterisk","symbols"],["✽️","heavy teardrop-spoked asterisk","symbols"],["✾️","six petalled black and white florette","symbols"],["✿️","black florette","symbols"],["❀️","white florette","symbols"],["❁️","eight petalled outlined black florette","symbols"],["❂️","circled open centre eight pointed star","symbols"],["❃️","heavy teardrop-spoked pinwheel asterisk","symbols"],["❄️","snowflake","symbols"],["❅️","tight trifoliate snowflake","symbols"],["❆️","heavy chevron snowflake","symbols"],["❇️","sparkle","symbols"],["❈️","heavy sparkle","symbols"],["❉️","balloon-spoked asterisk","symbols"],["❊️","eight teardrop-spoked propeller asterisk","symbols"],["❋️","heavy eight teardrop-spoked propeller asterisk","symbols"],["❌️","cross mark","symbols"],["❍️","shadowed white circle","symbols"],["❎️","negative squared cross mark","symbols"],["❏️","lower right drop-shadowed white square","symbols"],["❐️","upper right drop-shadowed white square","symbols"],["❑️","lower right shadowed white square","symbols"],["❒️","upper right shadowed white square","symbols"],["❓️","black question mark ornament","symbols"],["❔️","white question mark ornament","symbols"],["❕️","white exclamation mark ornament","symbols"],["❖️","black diamond minus white x","symbols"],["❗️","heavy exclamation mark symbol","symbols"],["❘️","light vertical bar","symbols"],["❙️","medium vertical bar","symbols"],["❚️","heavy vertical bar","symbols"],["❛️","heavy single turned comma quotation mark ornament","symbols"],["❜️","heavy single comma quotation mark ornament","symbols"],["❝️","heavy double turned comma quotation mark ornament","symbols"],["❞️","heavy double comma quotation mark ornament","symbols"],["❟️","heavy low single comma quotation mark ornament","symbols"],["❠️","heavy low double comma quotation mark ornament","symbols"],["❡️","curved stem paragraph sign ornament","symbols"],["❢️","heavy exclamation mark ornament","symbols"],["❣️","heavy heart exclamation mark ornament","hearts"],["❤️","heavy black heart","hearts"],["❥️","rotated heavy black heart bullet","hearts"],["❦️","floral heart","hearts"],["❧️","rotated floral heart bullet","hearts"],["❨️","medium left parenthesis ornament","symbols"],["❩️","medium right parenthesis ornament","symbols"],["❪️","medium flattened left parenthesis ornament","symbols"],["❫️","medium flattened right parenthesis ornament","symbols"],["❬️","medium left-pointing angle bracket ornament","symbols"],["❭️","medium right-pointing angle bracket ornament","symbols"],["❮️","heavy left-pointing angle quotation mark ornament","symbols"],["❯️","heavy right-pointing angle quotation mark ornament","symbols"],["❰️","heavy left-pointing angle bracket ornament","symbols"],["❱️","heavy right-pointing angle bracket ornament","symbols"],["❲️","light left tortoise shell bracket ornament","symbols"],["❳️","light right tortoise shell bracket ornament","symbols"],["❴️","medium left curly bracket ornament","symbols"],["❵️","medium right curly bracket ornament","symbols"],["❶️","dingbat negative circled digit one","symbols"],["❷️","dingbat negative circled digit two","symbols"],["❸️","dingbat negative circled digit three","symbols"],["❹️","dingbat negative circled digit four","symbols"],["❺️","dingbat negative circled digit five","symbols"],["❻️","dingbat negative circled digit six","symbols"],["❼️","dingbat negative circled digit seven","symbols"],["❽️","dingbat negative circled digit eight","symbols"],["❾️","dingbat negative circled digit nine","symbols"],["❿️","dingbat negative circled number ten","symbols"],["➀️","dingbat circled sans-serif digit one","symbols"],["➁️","dingbat circled sans-serif digit two","symbols"],["➂️","dingbat circled sans-serif digit three","symbols"],["➃️","dingbat circled sans-serif digit four","symbols"],["➄️","dingbat circled sans-serif digit five","symbols"],["➅️","dingbat circled sans-serif digit six","symbols"],["➆️","dingbat circled sans-serif digit seven","symbols"],["➇️","dingbat circled sans-serif digit eight","symbols"],["➈️","dingbat circled sans-serif digit nine","symbols"],["➉️","dingbat circled sans-serif number ten","symbols"],["➊️","dingbat negative circled sans-serif digit one","symbols"],["➋️","dingbat negative circled sans-serif digit two","symbols"],["➌️","dingbat negative circled sans-serif digit three","symbols"],["➍️","dingbat negative circled sans-serif digit four","symbols"],["➎️","dingbat negative circled sans-serif digit five","symbols"],["➏️","dingbat negative circled sans-serif digit six","symbols"],["➐️","dingbat negative circled sans-serif digit seven","symbols"],["➑️","dingbat negative circled sans-serif digit eight","symbols"],["➒️","dingbat negative circled sans-serif digit nine","symbols"],["➓️","dingbat negative circled sans-serif number ten","symbols"],["➔️","heavy wide-headed rightwards arrow","symbols"],["➕️","heavy plus sign","symbols"],["➖️","heavy minus sign","symbols"],["➗️","heavy division sign","symbols"],["➘️","heavy south east arrow","symbols"],["➙️","heavy rightwards arrow","symbols"],["➚️","heavy north east arrow","symbols"],["➛️","drafting point rightwards arrow","symbols"],["➜️","heavy round-tipped rightwards arrow","symbols"],["➝️","triangle-headed rightwards arrow","symbols"],["➞️","heavy triangle-headed rightwards arrow","symbols"],["➟️","dashed triangle-headed rightwards arrow","symbols"],["➠️","heavy dashed triangle-headed rightwards arrow","symbols"],["➡️","black rightwards arrow","symbols"],["➢️","three-d top-lighted rightwards arrowhead","symbols"],["➣️","three-d bottom-lighted rightwards arrowhead","symbols"],["➤️","black rightwards arrowhead","symbols"],["➥️","heavy black curved downwards and rightwards arrow","symbols"],["➦️","heavy black curved upwards and rightwards arrow","symbols"],["➧️","squat black rightwards arrow","symbols"],["➨️","heavy concave-pointed black rightwards arrow","symbols"],["➩️","right-shaded white rightwards arrow","symbols"],["➪️","left-shaded white rightwards arrow","symbols"],["➫️","back-tilted shadowed white rightwards arrow","symbols"],["➬️","front-tilted shadowed white rightwards arrow","symbols"],["➭️","heavy lower right-shadowed white rightwards arrow","symbols"],["➮️","heavy upper right-shadowed white rightwards arrow","symbols"],["➯️","notched lower right-shadowed white rightwards arrow","symbols"],["➰️","curly loop","symbols"],["➱️","notched upper right-shadowed white rightwards arrow","symbols"],["➲️","circled heavy white rightwards arrow","symbols"],["➳️","white-feathered rightwards arrow","symbols"],["➴️","black-feathered south east arrow","symbols"],["➵️","black-feathered rightwards arrow","symbols"],["➶️","black-feathered north east arrow","symbols"],["➷️","heavy black-feathered south east arrow","symbols"],["➸️","heavy black-feathered rightwards arrow","symbols"],["➹️","heavy black-feathered north east arrow","symbols"],["➺️","teardrop-barbed rightwards arrow","symbols"],["➻️","heavy teardrop-shanked rightwards arrow","symbols"],["➼️","wedge-tailed rightwards arrow","symbols"],["➽️","heavy wedge-tailed rightwards arrow","symbols"],["➾️","open-outlined rightwards arrow","symbols"],["➿️","double curly loop","symbols"],["⬀","north east white arrow","symbols"],["⬁","north west white arrow","symbols"],["⬂","south east white arrow","symbols"],["⬃","south west white arrow","symbols"],["⬄","left right white arrow","symbols"],["⬅","leftwards black arrow","symbols"],["⬆","upwards black arrow","symbols"],["⬇","downwards black arrow","symbols"],["⬈","north east black arrow","symbols"],["⬉","north west black arrow","symbols"],["⬊","south east black arrow","symbols"],["⬋","south west black arrow","symbols"],["⬌","left right black arrow","symbols"],["⬍","up down black arrow","symbols"],["⬎","rightwards arrow with tip downwards","symbols"],["⬏","rightwards arrow with tip upwards","symbols"],["⬐","leftwards arrow with tip downwards","symbols"],["⬑","leftwards arrow with tip upwards","symbols"],["⬒","square with top half black","symbols"],["⬓","square with bottom half black","symbols"],["⬔","square with upper right diagonal half black","symbols"],["⬕","square with lower left diagonal half black","symbols"],["⬖","diamond with left half black","symbols"],["⬗","diamond with right half black","symbols"],["⬘","diamond with top half black","symbols"],["⬙","diamond with bottom half black","symbols"],["⬚","dotted square","symbols"],["⬛","black large square","symbols"],["⬜","white large square","symbols"],["⬝","black very small square","symbols"],["⬞","white very small square","symbols"],["⬟","black pentagon","symbols"],["⬠","white pentagon","symbols"],["⬡","white hexagon","symbols"],["⬢","black hexagon","symbols"],["⬣","horizontal black hexagon","symbols"],["⬤","black large circle","symbols"],["⬥","black medium diamond","symbols"],["⬦","white medium diamond","symbols"],["⬧","black medium lozenge","symbols"],["⬨","white medium lozenge","symbols"],["⬩","black small diamond","symbols"],["⬪","black small lozenge","symbols"],["⬫","white small lozenge","symbols"],["⬬","black horizontal ellipse","symbols"],["⬭","white horizontal ellipse","symbols"],["⬮","black vertical ellipse","symbols"],["⬯","white vertical ellipse","symbols"],["⬰","left arrow with small circle","symbols"],["⬱","three leftwards arrows","symbols"],["⬲","left arrow with circled plus","symbols"],["⬳","long leftwards squiggle arrow","symbols"],["⬴","leftwards two-headed arrow with vertical stroke","symbols"],["⬵","leftwards two-headed arrow with double vertical stroke","symbols"],["⬶","leftwards two-headed arrow from bar","symbols"],["⬷","leftwards two-headed triple dash arrow","symbols"],["⬸","leftwards arrow with dotted stem","symbols"],["⬹","leftwards arrow with tail with vertical stroke","symbols"],["⬺","leftwards arrow with tail with double vertical stroke","symbols"],["⬻","leftwards two-headed arrow with tail","symbols"],["⬼","leftwards two-headed arrow with tail with vertical stroke","symbols"],["⬽","leftwards two-headed arrow with tail with double vertical stroke","symbols"],["⬾","leftwards arrow through x","symbols"],["⬿","wave arrow pointing directly left","symbols"],["⭀","equals sign above leftwards arrow","symbols"],["⭁","reverse tilde operator above leftwards arrow","symbols"],["⭂","leftwards arrow above reverse almost equal to","symbols"],["⭃","rightwards arrow through greater-than","symbols"],["⭄","rightwards arrow through superset","symbols"],["⭅","leftwards quadruple arrow","symbols"],["⭆","rightwards quadruple arrow","symbols"],["⭇","reverse tilde operator above rightwards arrow","symbols"],["⭈","rightwards arrow above reverse almost equal to","symbols"],["⭉","tilde operator above leftwards arrow","symbols"],["⭊","leftwards arrow above almost equal to","symbols"],["⭋","leftwards arrow above reverse tilde operator","symbols"],["⭌","rightwards arrow above reverse tilde operator","symbols"],["⭍","downwards triangle-headed zigzag arrow","symbols"],["⭎","short slanted north arrow","symbols"],["⭏","short backslanted south arrow","symbols"],["⭐","white medium star","symbols"],["⭑","black small star","symbols"],["⭒","white small star","symbols"],["⭓","black right-pointing pentagon","symbols"],["⭔","white right-pointing pentagon","symbols"],["⭕","heavy large circle","symbols"],["⭖","heavy oval with oval inside","symbols"],["⭗","heavy circle with circle inside","symbols"],["⭘","heavy circle","symbols"],["⭙","heavy circled saltire","symbols"],["⭚","slanted north arrow with hooked head","symbols"],["⭛","backslanted south arrow with hooked tail","symbols"],["⭜","slanted north arrow with horizontal tail","symbols"],["⭝","backslanted south arrow with horizontal tail","symbols"],["⭞","bent arrow pointing downwards then north east","symbols"],["⭟","short bent arrow pointing downwards then north east","symbols"],["⭠","leftwards triangle-headed arrow","symbols"],["⭡","upwards triangle-headed arrow","symbols"],["⭢","rightwards triangle-headed arrow","symbols"],["⭣","downwards triangle-headed arrow","symbols"],["⭤","left right triangle-headed arrow","symbols"],["⭥","up down triangle-headed arrow","symbols"],["⭦","north west triangle-headed arrow","symbols"],["⭧","north east triangle-headed arrow","symbols"],["⭨","south east triangle-headed arrow","symbols"],["⭩","south west triangle-headed arrow","symbols"],["⭪","leftwards triangle-headed dashed arrow","symbols"],["⭫","upwards triangle-headed dashed arrow","symbols"],["⭬","rightwards triangle-headed dashed arrow","symbols"],["⭭","downwards triangle-headed dashed arrow","symbols"],["⭮","clockwise triangle-headed open circle arrow","symbols"],["⭯","anticlockwise triangle-headed open circle arrow","symbols"],["⭰","leftwards triangle-headed arrow to bar","symbols"],["⭱","upwards triangle-headed arrow to bar","symbols"],["⭲","rightwards triangle-headed arrow to bar","symbols"],["⭳","downwards triangle-headed arrow to bar","symbols"],["⭶","north west triangle-headed arrow to bar","symbols"],["⭷","north east triangle-headed arrow to bar","symbols"],["⭸","south east triangle-headed arrow to bar","symbols"],["⭹","south west triangle-headed arrow to bar","symbols"],["⭺","leftwards triangle-headed arrow with double horizontal stroke","symbols"],["⭻","upwards triangle-headed arrow with double horizontal stroke","symbols"],["⭼","rightwards triangle-headed arrow with double horizontal stroke","symbols"],["⭽","downwards triangle-headed arrow with double horizontal stroke","symbols"],["⭾","horizontal tab key","symbols"],["⭿","vertical tab key","symbols"],["⮀","leftwards triangle-headed arrow over rightwards triangle-headed arrow","symbols"],["⮁","upwards triangle-headed arrow leftwards of downwards triangle-headed arrow","symbols"],["⮂","rightwards triangle-headed arrow over leftwards triangle-headed arrow","symbols"],["⮃","downwards triangle-headed arrow leftwards of upwards triangle-headed arrow","symbols"],["⮄","leftwards triangle-headed paired arrows","symbols"],["⮅","upwards triangle-headed paired arrows","symbols"],["⮆","rightwards triangle-headed paired arrows","symbols"],["⮇","downwards triangle-headed paired arrows","symbols"],["⮈","leftwards black circled white arrow","symbols"],["⮉","upwards black circled white arrow","symbols"],["⮊","rightwards black circled white arrow","symbols"],["⮋","downwards black circled white arrow","symbols"],["⮌","anticlockwise triangle-headed right u-shaped arrow","symbols"],["⮍","anticlockwise triangle-headed bottom u-shaped arrow","symbols"],["⮎","anticlockwise triangle-headed left u-shaped arrow","symbols"],["⮏","anticlockwise triangle-headed top u-shaped arrow","symbols"],["⮐","return left","symbols"],["⮑","return right","symbols"],["⮒","newline left","symbols"],["⮓","newline right","symbols"],["⮔","four corner arrows circling anticlockwise","symbols"],["⮕","rightwards black arrow","symbols"],["⮗","symbol for type a electronics","symbols"],["⮘","three-d top-lighted leftwards equilateral arrowhead","symbols"],["⮙","three-d right-lighted upwards equilateral arrowhead","symbols"],["⮚","three-d top-lighted rightwards equilateral arrowhead","symbols"],["⮛","three-d left-lighted downwards equilateral arrowhead","symbols"],["⮜","black leftwards equilateral arrowhead","symbols"],["⮝","black upwards equilateral arrowhead","symbols"],["⮞","black rightwards equilateral arrowhead","symbols"],["⮟","black downwards equilateral arrowhead","symbols"],["⮠","downwards triangle-headed arrow with long tip leftwards","symbols"],["⮡","downwards triangle-headed arrow with long tip rightwards","symbols"],["⮢","upwards triangle-headed arrow with long tip leftwards","symbols"],["⮣","upwards triangle-headed arrow with long tip rightwards","symbols"],["⮤","leftwards triangle-headed arrow with long tip upwards","symbols"],["⮥","rightwards triangle-headed arrow with long tip upwards","symbols"],["⮦","leftwards triangle-headed arrow with long tip downwards","symbols"],["⮧","rightwards triangle-headed arrow with long tip downwards","symbols"],["⮨","black curved downwards and leftwards arrow","symbols"],["⮩","black curved downwards and rightwards arrow","symbols"],["⮪","black curved upwards and leftwards arrow","symbols"],["⮫","black curved upwards and rightwards arrow","symbols"],["⮬","black curved leftwards and upwards arrow","symbols"],["⮭","black curved rightwards and upwards arrow","symbols"],["⮮","black curved leftwards and downwards arrow","symbols"],["⮯","black curved rightwards and downwards arrow","symbols"],["⮰","ribbon arrow down left","symbols"],["⮱","ribbon arrow down right","symbols"],["⮲","ribbon arrow up left","symbols"],["⮳","ribbon arrow up right","symbols"],["⮴","ribbon arrow left up","symbols"],["⮵","ribbon arrow right up","symbols"],["⮶","ribbon arrow left down","symbols"],["⮷","ribbon arrow right down","symbols"],["⮸","upwards white arrow from bar with horizontal bar","symbols"],["⮹","up arrowhead in a rectangle box","symbols"],["⮺","overlapping white squares","symbols"],["⮻","overlapping white and black squares","symbols"],["⮼","overlapping black squares","symbols"],["⮽","ballot box with light x","symbols"],["⮾","circled x","symbols"],["⮿","circled bold x","symbols"],["⯀","black square centred","symbols"],["⯁","black diamond centred","symbols"],["⯂","turned black pentagon","symbols"],["⯃","horizontal black octagon","symbols"],["⯄","black octagon","symbols"],["⯅","black medium up-pointing triangle centred","symbols"],["⯆","black medium down-pointing triangle centred","symbols"],["⯇","black medium left-pointing triangle centred","symbols"],["⯈","black medium right-pointing triangle centred","symbols"],["⯉","neptune form two","symbols"],["⯊","top half black circle","symbols"],["⯋","bottom half black circle","symbols"],["⯌","light four pointed black cusp","symbols"],["⯍","rotated light four pointed black cusp","symbols"],["⯎","white four pointed cusp","symbols"],["⯏","rotated white four pointed cusp","symbols"],["⯐","square position indicator","symbols"],["⯑","uncertainty sign","symbols"],["⯒","group mark","symbols"],["⯓","pluto form two","symbols"],["⯔","pluto form three","symbols"],["⯕","pluto form four","symbols"],["⯖","pluto form five","symbols"],["⯗","transpluto","symbols"],["⯘","proserpina","symbols"],["⯙","astraea","symbols"],["⯚","hygiea","symbols"],["⯛","pholus","symbols"],["⯜","nessus","symbols"],["⯝","white moon selena","symbols"],["⯞","black diamond on cross","symbols"],["⯟","true light moon arta","symbols"],["⯠","cupido","symbols"],["⯡","hades","symbols"],["⯢","zeus","symbols"],["⯣","kronos","symbols"],["⯤","apollon","symbols"],["⯥","admetos","symbols"],["⯦","vulcanus","symbols"],["⯧","poseidon","symbols"],["⯨","left half black star","symbols"],["⯩","right half black star","symbols"],["⯪","star with left half black","symbols"],["⯫","star with right half black","symbols"],["⯬","leftwards two-headed arrow with triangle arrowheads","symbols"],["⯭","upwards two-headed arrow with triangle arrowheads","symbols"],["⯮","rightwards two-headed arrow with triangle arrowheads","symbols"],["⯯","downwards two-headed arrow with triangle arrowheads","symbols"],["⯰","eris form one","symbols"],["⯱","eris form two","symbols"],["⯲","sedna","symbols"],["⯳","russian astrological symbol vigintile","symbols"],["⯴","russian astrological symbol novile","symbols"],["⯵","russian astrological symbol quintile","symbols"],["⯶","russian astrological symbol binovile","symbols"],["⯷","russian astrological symbol sentagon","symbols"],["⯸","russian astrological symbol tredecile","symbols"],["⯹","equals sign with infinity below","symbols"],["⯺","united symbol","symbols"],["⯻","separated symbol","symbols"],["⯼","doubled symbol","symbols"],["⯽","passed symbol","symbols"],["⯾","reversed right angle","symbols"],["⯿","hellschreiber pause symbol","symbols"],["↔","left right arrow","symbols"],["↕","up down arrow","symbols"],["↖","north west arrow","symbols"],["↗","north east arrow","symbols"],["↘","south east arrow","symbols"],["↙","south west arrow","symbols"],["↚","leftwards arrow with stroke","symbols"],["↛","rightwards arrow with stroke","symbols"],["↜","leftwards wave arrow","symbols"],["↝","rightwards wave arrow","symbols"],["↞","leftwards two headed arrow","symbols"],["↟","upwards two headed arrow","symbols"],["↠","rightwards two headed arrow","symbols"],["↡","downwards two headed arrow","symbols"],["↢","leftwards arrow with tail","symbols"],["↣","rightwards arrow with tail","symbols"],["↤","leftwards arrow from bar","symbols"],["↥","upwards arrow from bar","symbols"],["↦","rightwards arrow from bar","symbols"],["↧","downwards arrow from bar","symbols"],["↨","up down arrow with base","symbols"],["↩","leftwards arrow with hook","symbols"],["↪","rightwards arrow with hook","symbols"],["‼","double exclamation mark","symbols"],["⁉","exclamation question mark","symbols"],["〰","wavy dash","objects"],["〽","part alternation mark","objects"],["㊗","circled ideograph congratulation","objects"],["㊙","circled ideograph secret","objects"],["🀀","mahjong tile east wind","objects"],["🀁","mahjong tile south wind","objects"],["🀂","mahjong tile west wind","objects"],["🀃","mahjong tile north wind","objects"],["🀄","mahjong tile red dragon","objects"],["🀅","mahjong tile green dragon","objects"],["🀆","mahjong tile white dragon","objects"],["🀇","mahjong tile one of characters","objects"],["🀈","mahjong tile two of characters","objects"],["🀉","mahjong tile three of characters","objects"],["🀊","mahjong tile four of characters","objects"],["🀋","mahjong tile five of characters","objects"],["🀌","mahjong tile six of characters","objects"],["🀍","mahjong tile seven of characters","objects"],["🀎","mahjong tile eight of characters","objects"],["🀏","mahjong tile nine of characters","objects"],["🀐","mahjong tile one of bamboos","objects"],["🀑","mahjong tile two of bamboos","objects"],["🀒","mahjong tile three of bamboos","objects"],["🀓","mahjong tile four of bamboos","objects"],["🀔","mahjong tile five of bamboos","objects"],["🀕","mahjong tile six of bamboos","objects"],["🀖","mahjong tile seven of bamboos","objects"],["🀗","mahjong tile eight of bamboos","objects"],["🀘","mahjong tile nine of bamboos","objects"],["🀙","mahjong tile one of circles","objects"],["🀚","mahjong tile two of circles","objects"],["🀛","mahjong tile three of circles","objects"],["🀜","mahjong tile four of circles","objects"],["🀝","mahjong tile five of circles","objects"],["🀞","mahjong tile six of circles","objects"],["🀟","mahjong tile seven of circles","objects"],["🀠","mahjong tile eight of circles","objects"],["🀡","mahjong tile nine of circles","objects"],["🀢","mahjong tile plum","objects"],["🀣","mahjong tile orchid","objects"],["🀤","mahjong tile bamboo","objects"],["🀥","mahjong tile chrysanthemum","objects"],["🀦","mahjong tile spring","objects"],["🀧","mahjong tile summer","objects"],["🀨","mahjong tile autumn","objects"],["🀩","mahjong tile winter","objects"],["🀪","mahjong tile joker","objects"],["🀫","mahjong tile back","objects"],["🂠","playing card back","objects"],["🂡","playing card ace of spades","objects"],["🂢","playing card two of spades","objects"],["🂣","playing card three of spades","objects"],["🂤","playing card four of spades","objects"],["🂥","playing card five of spades","objects"],["🂦","playing card six of spades","objects"],["🂧","playing card seven of spades","objects"],["🂨","playing card eight of spades","objects"],["🂩","playing card nine of spades","objects"],["🂪","playing card ten of spades","objects"],["🂫","playing card jack of spades","objects"],["🂬","playing card knight of spades","objects"],["🂭","playing card queen of spades","objects"],["🂮","playing card king of spades","objects"],["🂱","playing card ace of hearts","hearts"],["🂲","playing card two of hearts","hearts"],["🂳","playing card three of hearts","hearts"],["🂴","playing card four of hearts","hearts"],["🂵","playing card five of hearts","hearts"],["🂶","playing card six of hearts","hearts"],["🂷","playing card seven of hearts","hearts"],["🂸","playing card eight of hearts","hearts"],["🂹","playing card nine of hearts","hearts"],["🂺","playing card ten of hearts","hearts"],["🂻","playing card jack of hearts","hearts"],["🂼","playing card knight of hearts","hearts"],["🂽","playing card queen of hearts","hearts"],["🂾","playing card king of hearts","hearts"],["🂿","playing card red joker","objects"],["🃁","playing card ace of diamonds","objects"],["🃂","playing card two of diamonds","objects"],["🃃","playing card three of diamonds","objects"],["🃄","playing card four of diamonds","objects"],["🃅","playing card five of diamonds","objects"],["🃆","playing card six of diamonds","objects"],["🃇","playing card seven of diamonds","objects"],["🃈","playing card eight of diamonds","objects"],["🃉","playing card nine of diamonds","objects"],["🃊","playing card ten of diamonds","objects"],["🃋","playing card jack of diamonds","objects"],["🃌","playing card knight of diamonds","objects"],["🃍","playing card queen of diamonds","objects"],["🃎","playing card king of diamonds","objects"],["🃏","playing card black joker","objects"],["🃑","playing card ace of clubs","objects"],["🃒","playing card two of clubs","objects"],["🃓","playing card three of clubs","objects"],["🃔","playing card four of clubs","objects"],["🃕","playing card five of clubs","objects"],["🃖","playing card six of clubs","objects"],["🃗","playing card seven of clubs","objects"],["🃘","playing card eight of clubs","objects"],["🃙","playing card nine of clubs","objects"],["🃚","playing card ten of clubs","objects"],["🃛","playing card jack of clubs","objects"],["🃜","playing card knight of clubs","objects"],["🃝","playing card queen of clubs","objects"],["🃞","playing card king of clubs","objects"],["🃟","playing card white joker","objects"],["🃠","playing card fool","objects"],["🃡","playing card trump-1","objects"],["🃢","playing card trump-2","objects"],["🃣","playing card trump-3","objects"],["🃤","playing card trump-4","objects"],["🃥","playing card trump-5","objects"],["🃦","playing card trump-6","objects"],["🃧","playing card trump-7","objects"],["🃨","playing card trump-8","objects"],["🃩","playing card trump-9","objects"],["🃪","playing card trump-10","objects"],["🃫","playing card trump-11","objects"],["🃬","playing card trump-12","objects"],["🃭","playing card trump-13","objects"],["🃮","playing card trump-14","objects"],["🃯","playing card trump-15","objects"],["🃰","playing card trump-16","objects"],["🃱","playing card trump-17","objects"],["🃲","playing card trump-18","objects"],["🃳","playing card trump-19","objects"],["🃴","playing card trump-20","objects"],["🃵","playing card trump-21","objects"],["✨","sparkles shine","symbols"],["✅","check done yes","symbols"],["❌","cross no wrong","symbols"],["☕","coffee tea","food"],["⏰","alarm clock time","objects"],["🌧️","rain","objects"]];
    let emojiMode = 'compose';
    let reactionTargetId = null;

    function getAudioContext() {
        if (!audioCtx) {
            audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        }
        if (audioCtx.state === 'suspended') {
            audioCtx.resume();
        }
        return audioCtx;
    }

    function playNotificationChime() {
        if (!soundEnabled) return;
        try {
            const ctx = getAudioContext();
            const now = ctx.currentTime;
            // Pleasant two-note chime (E5 -> A5) with soft harmonic decay
            [[659.25, 0], [880, 0.14]].forEach(([freq, delay]) => {
                const osc = ctx.createOscillator();
                const harm = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'sine'; osc.frequency.value = freq;
                harm.type = 'sine'; harm.frequency.value = freq * 2;
                const harmGain = ctx.createGain(); harmGain.gain.value = 0.25;
                gain.gain.setValueAtTime(0.0001, now + delay);
                gain.gain.exponentialRampToValueAtTime(0.18, now + delay + 0.02);
                gain.gain.exponentialRampToValueAtTime(0.0001, now + delay + 0.7);
                osc.connect(gain); harm.connect(harmGain); harmGain.connect(gain);
                gain.connect(ctx.destination);
                osc.start(now + delay); harm.start(now + delay);
                osc.stop(now + delay + 0.75); harm.stop(now + delay + 0.75);
            });
        } catch (e) { console.log('Audio chime error:', e); }
    }

    function toggleSound() {
        soundEnabled = !soundEnabled;
        localStorage.setItem('chat_sound_enabled', soundEnabled);
        applySoundUi();
        if (soundEnabled) {
            playNotificationChime();
        }
    }

    function applySoundUi() {
        const icon = document.getElementById('soundIcon');
        const mobileIcon = document.getElementById('mobileSoundIcon');
        const mobileText = document.getElementById('mobileSoundText');
        const settingsText = document.getElementById('settingsSoundText');
        if (soundEnabled) {
            if (icon) icon.className = 'fas fa-volume-up';
            if (mobileIcon) mobileIcon.className = 'fas fa-volume-up me-2 text-info';
            if (mobileText) mobileText.textContent = 'Sound: Enabled';
            if (settingsText) settingsText.textContent = 'Notification Sound: On';
        } else {
            if (icon) icon.className = 'fas fa-volume-off';
            if (mobileIcon) mobileIcon.className = 'fas fa-volume-off me-2 text-muted';
            if (mobileText) mobileText.textContent = 'Sound: Muted';
            if (settingsText) settingsText.textContent = 'Notification Sound: Off';
        }
    }

    // BROWSER NOTIFICATIONS (page open, opposite persona only, generic text)
    function applyBrowserNotifUi() {
        const txt = document.getElementById('browserNotifText');
        const icon = document.getElementById('browserNotifIcon');
        if (!('Notification' in window)) {
            if (txt) txt.textContent = 'Browser Notifications: Not supported';
            return;
        }
        const on = browserNotifEnabled && Notification.permission === 'granted';
        if (txt) txt.textContent = 'Browser Notifications: ' + (on ? 'On' : (Notification.permission === 'denied' ? 'Blocked in browser' : 'Off'));
        if (icon) icon.className = 'fas ' + (on ? 'fa-bell' : 'fa-bell-slash') + ' me-2';
    }
    function toggleBrowserNotifications() {
        if (!('Notification' in window)) { applyBrowserNotifUi(); return; }
        if (browserNotifEnabled && Notification.permission === 'granted') {
            browserNotifEnabled = false;
            localStorage.setItem('chat_browser_notif', 'false');
            applyBrowserNotifUi();
            return;
        }
        Notification.requestPermission().then(perm => {
            browserNotifEnabled = (perm === 'granted');
            localStorage.setItem('chat_browser_notif', browserNotifEnabled ? 'true' : 'false');
            applyBrowserNotifUi();
            if (browserNotifEnabled) {
                try { new Notification('Work Notes', { body: 'Notifications are on.' }); } catch(e) {}
            }
        }).catch(() => applyBrowserNotifUi());
    }
    function showBrowserNotification() {
        if (!browserNotifEnabled || !('Notification' in window) || Notification.permission !== 'granted') return;
        if (!document.hidden && document.hasFocus()) return; // page samne hai, chime kaafi hai
        try {
            const n = new Notification('Work Notes', { body: 'New entry received.', tag: 'work-notes-new' });
            n.onclick = function() { window.focus(); n.close(); };
        } catch(e) {}
    }

    // FONT SIZE (S/M/L/XL, persisted)
    function applyFontSize() {
        const sizes = { s: '0.85rem', m: '0.95rem', l: '1.08rem', xl: '1.22rem' };
        if (!sizes[wnFontSize]) wnFontSize = 'm';
        const card = document.getElementById('chatMainCard');
        if (card) card.style.setProperty('--wn-font-size', sizes[wnFontSize]);
        document.querySelectorAll('.font-size-btn').forEach(b => {
            b.classList.toggle('active', b.getAttribute('data-font-size') === wnFontSize);
        });
    }
    function setFontSize(size) {
        wnFontSize = size;
        localStorage.setItem('chat_font_size', size);
        applyFontSize();
    }

    // DRAFT AUTOSAVE (per persona, localStorage)
    function draftKey(persona) { return 'chat_draft_' + (persona || activePersona); }
    function saveDraft() {
        if (editingMessageId) return;
        const input = document.getElementById('messageInput');
        if (!input) return;
        try {
            if (input.value) localStorage.setItem(draftKey(), input.value);
            else localStorage.removeItem(draftKey());
        } catch(e) {}
    }
    function restoreDraft() {
        const input = document.getElementById('messageInput');
        if (!input) return;
        let draft = '';
        try { draft = localStorage.getItem(draftKey()) || ''; } catch(e) {}
        input.value = draft;
        autoResizeTextarea(input);
        handleMessageInput(input);
    }
    function clearDraft() {
        try { localStorage.removeItem(draftKey()); } catch(e) {}
    }

    // CHAT THEMES HANDLER
    function toggleChatTheme() {
        activeChatTheme = (activeChatTheme === 'white') ? 'midnight' : 'white';
        localStorage.setItem('chat_theme_name', activeChatTheme);
        applyThemeUi();
        syncThemeToServer(activeChatTheme);
    }

    function selectChatTheme(themeName, btn) {
        activeChatTheme = themeName;
        localStorage.setItem('chat_theme_name', themeName);
        applyThemeUi();
        syncThemeToServer(themeName);
        document.querySelectorAll('#themePickerGrid .theme-card').forEach(c => c.classList.remove('active'));
        if (btn) btn.classList.add('active');
    }

    function toggleAutoDeleteSetting(enabled) {
        fetch('{{ route("chat.preferences") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ auto_delete_24h: enabled })
        }).then(() => { if (enabled) fetchMessages(true); })
          .catch(e => console.error('Auto-delete sync error:', e));
    }

    function toggleAutoDeleteSeenSetting(enabled) {
        fetch('{{ route("chat.preferences") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ auto_delete_seen_1h: enabled })
        }).then(() => { if (enabled) fetchMessages(true); })
          .catch(e => console.error('Auto-delete seen sync error:', e));
    }

    function syncThemeToServer(themeName) {
        fetch('{{ route("chat.preferences") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ theme: themeName })
        }).catch(e => console.error('Theme sync error:', e));
    }

    function applyThemeUi() {
        const card = document.getElementById('chatMainCard');
        const icon = document.getElementById('themeIcon');
        const text = document.getElementById('themeBtnText');
        if (!card) return;

        // Remove all theme classes first
        card.classList.remove('chat-theme-white', 'chat-theme-ocean', 'chat-theme-emerald', 'chat-theme-amethyst');

        const mobIcon = document.getElementById('mobileThemeIcon');
        const mobText = document.getElementById('mobileThemeText');

        if (activeChatTheme === 'white') {
            card.classList.add('chat-theme-white');
            if (icon) icon.className = 'fas fa-moon me-1 text-dark';
            if (text) text.textContent = 'Black BG';
            if (mobIcon) mobIcon.className = 'fas fa-moon me-2 text-dark';
            if (mobText) mobText.textContent = 'Switch to Dark Theme';
        } else {
            if (activeChatTheme !== 'midnight') {
                card.classList.add('chat-theme-' + activeChatTheme);
            }
            if (icon) icon.className = 'fas fa-sun me-1 text-warning';
            if (text) text.textContent = 'White BG';
            if (mobIcon) mobIcon.className = 'fas fa-sun me-2 text-warning';
            if (mobText) mobText.textContent = 'Switch to Light Theme';
        }

        // Highlight matching theme card in modal
        document.querySelectorAll('#themePickerGrid .theme-card').forEach(c => {
            const isMatch = c.getAttribute('onclick') && c.getAttribute('onclick').includes("'" + activeChatTheme + "'");
            c.classList.toggle('active', isMatch);
        });
    }

    // PRIVACY CONTROLS
    function toggleActiveStatusSetting(checked) {
        userActiveStatus = checked;
        localStorage.setItem('chat_active_status', checked);
    }

    function toggleReadReceiptsSetting(checked) {
        userReadReceipts = checked;
        localStorage.setItem('chat_read_receipts', checked);
    }

    // PRIVACY BLUR MODE
    function togglePrivacyBlur() {
        blurEnabled = !blurEnabled;
        localStorage.setItem('chat_blur_enabled', blurEnabled);
        applyBlurUi();
    }

    function applyBlurUi() {
        const card = document.getElementById('chatMainCard');
        const icon = document.getElementById('blurIcon');
        const badge = document.getElementById('blurBadge');
        const btnText = document.getElementById('blurBtnText');
        const mobIcon = document.getElementById('mobileBlurIcon');
        const mobText = document.getElementById('mobileBlurText');

        if (blurEnabled) {
            if (card) card.classList.add('privacy-blur-active');
            if (icon) icon.className = 'fas fa-eye-slash text-warning';
            if (badge) badge.classList.remove('d-none');
            if (btnText) btnText.textContent = 'Unblur';
            if (mobIcon) mobIcon.className = 'fas fa-eye text-warning me-2';
            if (mobText) mobText.textContent = 'Disable Privacy Blur';
        } else {
            if (card) card.classList.remove('privacy-blur-active');
            if (icon) icon.className = 'fas fa-eye-slash';
            if (badge) badge.classList.add('d-none');
            if (btnText) btnText.textContent = 'Blur';
            if (mobIcon) mobIcon.className = 'fas fa-eye-slash text-info me-2';
            if (mobText) mobText.textContent = 'Privacy Blur Mode';
        }
        updateInputBlurState();
    }

    function toggleMobileHeaderMenu(e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        const menu = document.getElementById('mobileHeaderDropdownMenu') || document.querySelector('.mobile-header-dropdown');
        const btn = document.getElementById('btnMobileHeaderMenu');
        if (!menu) return;
        const isShown = menu.classList.contains('show');
        if (isShown) {
            menu.classList.remove('show');
            if (btn) btn.setAttribute('aria-expanded', 'false');
        } else {
            document.querySelectorAll('.dropdown-menu.show').forEach(el => el.classList.remove('show'));
            menu.classList.add('show');
            if (btn) btn.setAttribute('aria-expanded', 'true');
        }
    }

    function closeMobileHeaderMenu() {
        const menu = document.getElementById('mobileHeaderDropdownMenu') || document.querySelector('.mobile-header-dropdown');
        const btn = document.getElementById('btnMobileHeaderMenu');
        if (menu) menu.classList.remove('show');
        if (btn) btn.setAttribute('aria-expanded', 'false');
    }

    let inputHover = false;

    function handleInputHover(isHovering) {
        inputHover = isHovering;
        updateInputBlurState();
    }

    function updateInputBlurState() {
        const wrap = document.querySelector('.chat-input-bar-wrap');
        const textarea = document.getElementById('messageInput');
        if (!textarea) return;
        const _fi=document.getElementById('attachmentInput'); const hasText = textarea.value.trim().length > 0 || !!(_fi && _fi.files.length);

        if (hasText) {
            textarea.classList.add('has-text');
        } else {
            textarea.classList.remove('has-text');
        }

        if (blurEnabled && hasText && !inputHover) {
            if (wrap) wrap.classList.remove('input-hovered');
            textarea.style.setProperty('filter', 'blur(5px)', 'important');
            textarea.style.setProperty('opacity', '0.45', 'important');
        } else {
            if (wrap && inputHover) wrap.classList.add('input-hovered');
            textarea.style.filter = '';
            textarea.style.opacity = '';
        }
    }

    function focusMessageInput() {
        const input = document.getElementById('messageInput');
        if (input) input.focus();
    }

    function updateActivePersona(persona) {
        saveDraft(); // puranay persona ka draft mehfooz
        activePersona = persona;
        restoreDraft();
        setTimeout(() => fetchMessages(), 50);
        localStorage.setItem('chat_active_persona', persona);
        
        // Re-render conversation stream so sent messages are on the RIGHT and received on the LEFT
        document.getElementById('messagesStream').innerHTML = '';
        lastRenderedDate = '';
        lastRenderedSender = null;
        lastRenderedRowEl = null;
        lastMessageId = 0;
        fetchMessages(true);
    }

    function autoResizeTextarea(textarea) {
        if (!textarea) return;
        textarea.style.height = '44px';
        if (textarea.scrollHeight > 44) {
            textarea.style.height = Math.min(textarea.scrollHeight, 120) + 'px';
            textarea.style.overflowY = textarea.scrollHeight > 120 ? 'auto' : 'hidden';
        } else {
            textarea.style.overflowY = 'hidden';
        }
    }

    // ===================================================
    // DETERMINISTIC OVERLAYS FINITE STATE MACHINE (FSM)
    // Mutually exclusive overlays: 'none' | 'emoji' | 'search' | 'reactions' | 'settings'
    // ===================================================
    let activeOverlay = 'none';

    function setOverlay(nextOverlay) {
        if (activeOverlay === nextOverlay) {
            closeAllOverlays();
            return;
        }

        closeAllOverlays();
        activeOverlay = nextOverlay;

        if (nextOverlay === 'emoji') {
            const drawer = document.getElementById('emojiPickerPopup');
            if (drawer) {
                drawer.classList.remove('d-none');
                renderEmojiCategory('all');
                const searchInput = document.getElementById('emojiSearchInput');
                if (searchInput) searchInput.focus();
            }
        } else if (nextOverlay === 'search') {
            const bar = document.getElementById('chatSearchBar');
            if (bar) {
                bar.classList.remove('d-none');
                searchActive = true;
                const searchInput = document.getElementById('searchInput');
                if (searchInput) {
                    searchInput.value = '';
                    searchInput.focus();
                }
            }
        }
    }

    function closeAllOverlays() {
        // 1. Emoji drawer
        const drawer = document.getElementById('emojiPickerPopup');
        if (drawer && !drawer.classList.contains('d-none')) {
            drawer.classList.add('d-none');
        }

        // 2. Search bar
        const bar = document.getElementById('chatSearchBar');
        if (bar && !bar.classList.contains('d-none')) {
            bar.classList.add('d-none');
            searchActive = false;
            const badge = document.getElementById('searchResultsBadge');
            if (badge) badge.classList.add('d-none');
            const searchInput = document.getElementById('searchInput');
            if (searchInput) searchInput.value = '';
            document.querySelectorAll('#messagesStream .message-row').forEach(row => {
                row.classList.remove('search-hidden', 'search-match');
                const textEl = row.querySelector('.message-text');
                if (textEl && textEl.dataset.originalHtml) {
                    textEl.innerHTML = textEl.dataset.originalHtml;
                    delete textEl.dataset.originalHtml;
                }
            });
        }

        // 3. Quick reactions
        closeAllQuickReactions();

        // 4. Mobile active message rows
        document.querySelectorAll('#messagesStream .message-row.mobile-active').forEach(r => {
            r.classList.remove('mobile-active');
        });

        activeOverlay = 'none';
    }

    // ===================================================
    // FULL MEDIA DRAWER (EMOJIS, STICKERS, GIFS)
    // ===================================================
    function toggleEmojiPicker(mode, messageId) {
        emojiMode = mode || 'compose';
        reactionTargetId = messageId || null;
        const title = document.getElementById('emojiDrawerTitle');
        if (title) title.innerHTML = emojiMode === 'reaction' ? 'React with emoji' : '<i class="far fa-smile text-primary me-1.5"></i> Emojis';
        if (activeOverlay === 'emoji' && emojiMode === 'compose') {
            closeAllOverlays();
        } else {
            setOverlay('emoji');
            const inp = document.getElementById('emojiSearchInput');
            if (inp) { inp.value=''; setTimeout(()=>inp.focus(),50); }
            renderEmojiCategory('all');
        }
    }

    function switchEmojiCategory(cat, e) {
        document.querySelectorAll('.btn-emoji-tab').forEach(btn => btn.classList.remove('active'));
        if (e && e.target) e.target.classList.add('active');
        renderEmojiCategory(cat);
    }

    function renderEmojiList(list) {
        const grid = document.getElementById('emojiGrid');
        if (!grid) return;
        grid.innerHTML = '';
        const frag = document.createDocumentFragment();
        list.forEach(entry => {
            const item = document.createElement('div');
            item.className = 'emoji-grid-item';
            item.textContent = entry[0];
            item.title = entry[1];
            item.onclick = function() { pickEmoji(entry[0]); };
            frag.appendChild(item);
        });
        grid.appendChild(frag);
        if (!list.length) grid.innerHTML = '<div class="text-white-50 small p-3">No emojis found</div>';
    }
    function renderEmojiCategory(cat) {
        const grid = document.getElementById('emojiGrid');
        if (grid) grid.scrollTop = 0;
        renderEmojiList(cat === 'all' ? emojiDataset : emojiDataset.filter(e => e[2] === cat));
    }
    function filterEmojis() {
        const q = (document.getElementById('emojiSearchInput').value || '').trim().toLowerCase();
        if (!q) { renderEmojiCategory('all'); return; }
        const terms = q.split(/\s+/);
        renderEmojiList(emojiDataset.filter(e => terms.every(t => e[1].includes(t) || e[0] === q)));
    }
    function pickEmoji(emoji) {
        if (emojiMode === 'reaction' && reactionTargetId) {
            toggleReaction(reactionTargetId, emoji);
            closeAllOverlays();
            emojiMode = 'compose'; reactionTargetId = null;
        } else {
            appendEmoji(emoji);
        }
    }
    function appendEmoji(emoji) {
        const input = document.getElementById('messageInput');
        if (!input) return;
        input.value += emoji;
        input.focus();
        autoResizeTextarea(input);
        handleMessageInput(input);
    }

    function sendDirectMediaMessage(text) {
        const input = document.getElementById('messageInput');
        if (input) {
            input.value = text;
            handleMessageInput(input);
        }
        sendMessage(activePersona);
        const drawer = document.getElementById('emojiPickerPopup');
        if (drawer) drawer.classList.add('d-none');
    }

    // ===================================================
    // SEARCH IN CONVERSATION
    // ===================================================
    function toggleSearch() {
        if (activeOverlay === 'search') {
            closeAllOverlays();
        } else {
            setOverlay('search');
        }
    }

    function closeSearch() {
        closeAllOverlays();
    }

    function handleSearch(query) {
        const q = (query || '').trim().toLowerCase();
        const badge = document.getElementById('searchResultsBadge');
        const rows = document.querySelectorAll('#messagesStream .message-row');

        if (!q) {
            if (badge) badge.classList.add('d-none');
            rows.forEach(row => {
                row.classList.remove('search-hidden', 'search-match');
                const textEl = row.querySelector('.message-text');
                if (textEl && textEl.dataset.originalHtml) {
                    textEl.innerHTML = textEl.dataset.originalHtml;
                    delete textEl.dataset.originalHtml;
                }
            });
            return;
        }

        let matchCount = 0;
        let firstMatchRow = null;

        rows.forEach(row => {
            const textEl = row.querySelector('.message-text');
            if (!textEl) return;

            if (!textEl.dataset.originalHtml) {
                textEl.dataset.originalHtml = textEl.innerHTML;
            }

            const rawText = textEl.innerText.toLowerCase();
            if (rawText.includes(q)) {
                matchCount++;
                row.classList.remove('search-hidden');
                row.classList.add('search-match');
                if (!firstMatchRow) firstMatchRow = row;

                // Highlight matching characters safely
                const regex = new RegExp(`(${escapeRegex(q)})`, 'gi');
                textEl.innerHTML = textEl.dataset.originalHtml.replace(regex, '<mark class="search-highlight">$1</mark>');
            } else {
                row.classList.add('search-hidden');
                row.classList.remove('search-match');
                textEl.innerHTML = textEl.dataset.originalHtml;
            }
        });

        searchMatches = Array.from(document.querySelectorAll('#messagesStream .message-row.search-match'));
        searchIdx = searchMatches.length ? 0 : -1;
        if (badge) {
            badge.textContent = matchCount ? `1 / ${matchCount}` : '0 matches';
            badge.classList.remove('d-none');
        }

        if (firstMatchRow) {
            firstMatchRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }

    function escapeRegex(string) {
        return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    }

    // ===================================================
    // REPLY & EDIT FUNCTIONALITY
    // ===================================================
    function replyToMessage(id, sender, text) {
        cancelEdit();
        replyingTo = { id: id, sender: sender, text: text };
        const replyBar = document.getElementById('replyBar');
        const replySender = document.getElementById('replySenderName');
        const replyPreview = document.getElementById('replyPreviewText');

        if (replySender) replySender.textContent = sender || 'Participant';
        if (replyPreview) replyPreview.textContent = text || '';
        if (replyBar) replyBar.classList.remove('d-none');

        const input = document.getElementById('messageInput');
        if (input) input.focus();
    }

    function cancelReply() {
        replyingTo = null;
        const replyBar = document.getElementById('replyBar');
        if (replyBar) replyBar.classList.add('d-none');
    }

    function startEditMessage(id, text) {
        cancelReply();
        editingMessageId = id;
        const editBar = document.getElementById('editBar');
        if (editBar) editBar.classList.remove('d-none');

        const input = document.getElementById('messageInput');
        if (input) {
            input.value = text;
            autoResizeTextarea(input);
            handleMessageInput(input);
            input.focus();
            input.setSelectionRange(input.value.length, input.value.length);
        }
    }

    function cancelEdit() {
        editingMessageId = null;
        const editBar = document.getElementById('editBar');
        if (editBar) editBar.classList.add('d-none');

        restoreDraft(); // edit cancel honay par asal draft wapas
    }

    function handleInputKey(event) {
        if (event.key === 'Escape') {
            if (editingMessageId) cancelEdit();
            if (replyingTo) cancelReply();
            if (searchActive) closeSearch();
            return;
        }

        if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
            event.preventDefault();
            sendMessage(activePersona);
        }
    }

    // ===================================================
    // MESSAGE ACTIONS: UNSEND, PIN, COPY, FORWARD
    // ===================================================
    function removeMessageElement(row) {
        if (!row) return;
        const prevRow = row.previousElementSibling;
        const nextRow = row.nextElementSibling;
        const stream = document.getElementById('messagesStream');

        row.remove();

        // Restore avatar to previous consecutive message if it became the last one
        if (prevRow && prevRow.classList.contains('message-row')) {
            if (!nextRow || !nextRow.classList.contains('message-row') || nextRow.dataset.sender !== prevRow.dataset.sender) {
                const avatar = prevRow.querySelector('.bubble-avatar');
                if (avatar) avatar.classList.remove('avatar-hidden');
                prevRow.classList.remove('group-middle', 'group-first');
                prevRow.classList.add('group-last');
            }
        }

        // Clean up empty date dividers and show empty state if all messages removed
        if (stream) {
            const messageRows = stream.querySelectorAll('.message-row');
            if (messageRows.length === 0) {
                stream.innerHTML = '';
                lastRenderedDate = '';
                lastRenderedSender = null;
                lastRenderedRowEl = null;
                const emptyChat = document.getElementById('emptyChat');
                if (emptyChat) emptyChat.classList.remove('d-none'); emptyChat.classList.add('d-flex');
            } else {
                // Remove any date dividers that have no following message rows
                stream.querySelectorAll('.date-divider').forEach(divider => {
                    let next = divider.nextElementSibling;
                    let hasRow = false;
                    while (next && !next.classList.contains('date-divider')) {
                        if (next.classList.contains('message-row')) {
                            hasRow = true;
                            break;
                        }
                        next = next.nextElementSibling;
                    }
                    if (!hasRow) divider.remove();
                });
            }
        }
    }

    function unsendMessage(id) {
        if (!confirm('Unsend this message for everyone?')) return;

        // Immediately remove from sender's view with zero trace
        const row = document.getElementById('msg-' + id);
        if (row) {
            removeMessageElement(row);
        }

        if (currentPinnedMessage && currentPinnedMessage.id == id) {
            currentPinnedMessage = null;
            hidePinnedBanner();
        }

        fetch('{{ route("chat.delete", ":id") }}'.replace(':id', id), {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .catch(err => console.error('Unsend error:', err));
    }

    function forwardMessage(id, text) {
        const input = document.getElementById('messageInput');
        if (!input) return;
        input.value = text;
        autoResizeTextarea(input);
        handleMessageInput(input);
        input.focus();
        scrollToBottom(true);
    }

    function togglePinMessage(id) {
        fetch('{{ route("chat.pin") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                message_id: id,
                id: id
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                if (data.message && data.message.is_pinned) {
                    currentPinnedMessage = data.message;
                    showPinnedBanner(data.message);
                } else {
                    currentPinnedMessage = null;
                    hidePinnedBanner();
                }
                if (data.message) {
                    updateExistingMessage(data.message);
                }
            }
        })
        .catch(err => console.error('Pin error:', err));
    }

    function unpinCurrentMessage() {
        if (!currentPinnedMessage) return;
        togglePinMessage(currentPinnedMessage.id);
    }

    function showPinnedBanner(msg) {
        const banner = document.getElementById('pinnedMessageBanner');
        const sender = document.getElementById('pinnedSender');
        const text = document.getElementById('pinnedText');
        if (!banner) return;
        if (sender) sender.textContent = msg.sender_name || 'Pinned';
        if (text) text.textContent = msg.message || '';
        banner.classList.remove('d-none');
    }

    function hidePinnedBanner() {
        const banner = document.getElementById('pinnedMessageBanner');
        if (banner) banner.classList.add('d-none');
    }

    function scrollToPinnedMessage() {
        if (!currentPinnedMessage) return;
        scrollToMessage(currentPinnedMessage.id);
    }

    function scrollToMessage(id) {
        const el = document.getElementById('msg-' + id);
        if (!el) return;
        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        el.classList.add('message-highlight-flash');
        setTimeout(() => el.classList.remove('message-highlight-flash'), 1600);
    }

    // ===================================================
    // REACTIONS & QUICK REACTION BAR (OPTIMISTIC UI: 0ms)
    // ===================================================
    function optimisticToggleReaction(messageId, emoji) {
        const row = document.getElementById('msg-' + messageId);
        if (!row) return;
        const bubble = row.querySelector('.message-bubble');
        if (!bubble) return;

        let reactionsWrap = row.querySelector('.bubble-reactions');
        if (!reactionsWrap) {
            reactionsWrap = document.createElement('div');
            reactionsWrap.className = 'bubble-reactions';
            bubble.appendChild(reactionsWrap);
        }

        let targetPill = null;
        reactionsWrap.querySelectorAll('.reaction-pill').forEach(pill => {
            const emSpan = pill.querySelector('.reaction-emoji');
            if (emSpan && emSpan.textContent.trim() === emoji) {
                targetPill = pill;
            }
        });

        if (targetPill) {
            const countSpan = targetPill.querySelector('.reaction-count');
            let count = parseInt(countSpan ? countSpan.textContent : '1', 10) || 1;
            const isActive = targetPill.classList.contains('active');

            if (isActive) {
                count--;
                if (count <= 0) {
                    targetPill.remove();
                    if (reactionsWrap.querySelectorAll('.reaction-pill').length === 0) {
                        reactionsWrap.remove();
                    }
                } else {
                    if (countSpan) countSpan.textContent = count;
                    targetPill.classList.remove('active');
                }
            } else {
                count++;
                if (countSpan) countSpan.textContent = count;
                targetPill.classList.add('active');
            }
        } else {
            const newPill = document.createElement('button');
            newPill.type = 'button';
            newPill.className = 'reaction-pill active';
            newPill.onclick = function() {
                toggleReaction(messageId, emoji);
            };
            newPill.innerHTML = `
                <span class="reaction-emoji">${emoji}</span>
                <span class="reaction-count">1</span>
            `;
            reactionsWrap.appendChild(newPill);
        }
    }

    function toggleReaction(messageId, emoji) {
        closeAllQuickReactions();

        // 0ms INSTANT OPTIMISTIC UI:
        optimisticToggleReaction(messageId, emoji);
        if (emoji === '❤️') {
            const row = document.getElementById('msg-' + messageId);
            if (row) {
                const bubble = row.querySelector('.message-bubble');
                if (bubble) showHeartBurst(bubble);
            }
        }

        fetch('{{ route("chat.react") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                message_id: messageId,
                id: messageId,
                emoji: emoji,
                sender_name: activePersona,
                user: activePersona
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success' && data.message) {
                updateExistingMessage(data.message);
            }
        })
        .catch(err => console.error('Reaction error:', err));
    }

    function showQuickReactions(messageId, event) {
        if (event) event.stopPropagation();
        const existingBar = document.getElementById('quickBar-' + messageId);
        if (existingBar) {
            existingBar.remove();
            activeOverlay = 'none';
            return;
        }

        closeAllOverlays();
        activeOverlay = 'reactions';

        const row = document.getElementById('msg-' + messageId);
        if (!row) return;

        const bubble = row.querySelector('.message-bubble');
        if (!bubble) return;

        const quickBar = document.createElement('div');
        quickBar.id = 'quickBar-' + messageId;
        quickBar.className = 'quick-reaction-bar quick-reactions-bar shadow-lg';

        const quickEmojis = ['❤️', '👍', '😂', '🔥', '👏', '🎉', '😢'];
        quickEmojis.forEach(em => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'quick-reaction-btn';
            btn.textContent = em;
            btn.onclick = function(e) {
                e.stopPropagation();
                toggleReaction(messageId, em);
                closeAllOverlays();
            };
            quickBar.appendChild(btn);
        });

        const moreBtn = document.createElement('button');
        moreBtn.type = 'button';
        moreBtn.className = 'quick-reaction-btn quick-reaction-more';
        moreBtn.textContent = '+';
        moreBtn.title = 'All emojis';
        moreBtn.onclick = function(e) { e.stopPropagation(); toggleEmojiPicker('reaction', messageId); };
        quickBar.appendChild(moreBtn);
        bubble.appendChild(quickBar);
    }

    function closeAllQuickReactions() {
        document.querySelectorAll('.quick-reactions-bar, .quick-reaction-bar').forEach(bar => bar.remove());
        if (activeOverlay === 'reactions') {
            activeOverlay = 'none';
        }
    }

    function showHeartBurst(bubble) {
        if (!bubble) return;
        const heartPop = document.createElement('div');
        heartPop.className = 'heart-pop-animation';
        heartPop.textContent = '❤️';
        bubble.appendChild(heartPop);
        setTimeout(() => heartPop.remove(), 700);
    }

    // ===================================================
    // UPDATE PARTICIPANT NAMES
    // ===================================================
    function saveParticipantNames() {
        const n1 = document.getElementById('inputName1').value.trim();
        const n2 = document.getElementById('inputName2').value.trim();
        const alertBox = document.getElementById('namesAlert');

        if (!n1 || !n2) {
            if (alertBox) {
                alertBox.textContent = 'Both participant names are required.';
                alertBox.classList.remove('d-none');
            }
            return;
        }

        fetch('{{ route("chat.updateNames") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ name1: n1, name2: n2 })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                participantNames.name1 = data.name1;
                participantNames.name2 = data.name2;
                activePersona = data.name1;

                // Update UI Labels
                document.getElementById('radioLabel1').textContent = data.name1;
                document.getElementById('persona1').value = data.name1;
                document.getElementById('radioLabel2').textContent = data.name2;
                document.getElementById('persona2').value = data.name2;

                // Close modal
                const modalEl = document.getElementById('chatSettingsModal') || document.getElementById('editNamesModal');
                if (modalEl) {
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) modal.hide();
                }

                // Re-render messages
                document.getElementById('messagesStream').innerHTML = '';
                lastRenderedDate = '';
                lastRenderedSender = null;
                lastRenderedRowEl = null;
                lastMessageId = 0;
                fetchMessages(true);
            }
        });
    }

    // ===================================================
    // INITIAL LOAD & LIFECYCLE
    // ===================================================
    let chatEngineStarted = false;

    let pollBackoffMs = 1500;
    let pollCount = 0;
    function schedulePoll(delay) {
        if (pollInterval) clearTimeout(pollInterval);
        pollInterval = setTimeout(() => fetchMessages(false), delay ?? pollBackoffMs);
    }
    function startPolling() { schedulePoll(1500); }
    function stopPolling() {
        if (pollInterval) { clearTimeout(pollInterval); pollInterval = null; }
    }
    // Immediate sync when tab/window regains focus or network returns.
    ['focus','pageshow','online'].forEach(ev => window.addEventListener(ev, () => {
        if (!chatEngineStarted) return;
        pollBackoffMs = 1500;
        fetchMessages(false, true);
    }));

    function startChatEngine() {
        if (chatEngineStarted) return;
        chatEngineStarted = true;

        applySoundUi();
        applyThemeUi();
        applyBlurUi();
        applyBrowserNotifUi();
        applyFontSize();

        // Restore privacy toggles
        const toggleActive = document.getElementById('toggleActiveStatus');
        if (toggleActive) toggleActive.checked = userActiveStatus;
        const toggleReceipts = document.getElementById('toggleReadReceipts');
        if (toggleReceipts) toggleReceipts.checked = userReadReceipts;

        // Sync active persona radio button
        if (activePersona === participantNames.name2) {
            const r2 = document.getElementById('persona2');
            if (r2) r2.checked = true;
        } else {
            const r1 = document.getElementById('persona1');
            if (r1) r1.checked = true;
        }

        fetchMessages(true);
        startPolling();

        // Initialize message input & button state
        const msgInput = document.getElementById('messageInput');
        if (msgInput) {
            restoreDraft();
            msgInput.focus();
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Ensure breadcrumbs and footer are completely removed from chat page
        document.querySelectorAll('.page-header, footer, .footer, .main-panel .footer').forEach(function(el) {
            el.remove();
        });

        @if($isUnlocked)
            unlockChatInUi();
        @endif
        updateInputBlurState();

        document.addEventListener('visibilitychange', function() {
            if (!chatEngineStarted) return;
            if (document.hidden) {
                schedulePoll(15000); // slow background sync, never fully stopped
            } else {
                pollBackoffMs = 1500;
                fetchMessages(false, true);
            }
        });

        const container = document.getElementById('chatContainer');
        if (container) {
            container.addEventListener('scroll', function() {
                const btnScroll = document.getElementById('btnScrollBottom');
                if (!btnScroll) return;
                const isNearBot = container.scrollHeight - container.scrollTop - container.clientHeight < 120;
                if (isNearBot) {
                    btnScroll.classList.add('d-none');
                } else {
                    btnScroll.classList.remove('d-none');
                }
            });
        }

        // Close overlays when clicking outside
        document.addEventListener('click', function(e) {
            if (activeOverlay === 'emoji') {
                const drawer = document.getElementById('emojiPickerPopup');
                if (drawer && !drawer.contains(e.target) && !e.target.closest('button[onclick="toggleEmojiPicker()"]')) {
                    closeAllOverlays();
                }
            }

            if (activeOverlay === 'reactions') {
                if (!e.target.closest('.quick-reactions-bar') && !e.target.closest('.quick-reaction-bar') && !e.target.closest('.btn-bubble-react')) {
                    closeAllQuickReactions();
                }
            }

            // Dismiss mobile floating actions when tapping anywhere outside message row
            if (!e.target.closest('.message-row')) {
                document.querySelectorAll('#messagesStream .message-row.mobile-active').forEach(r => {
                    r.classList.remove('mobile-active');
                });
            }

            // Dismiss mobile 3-dots dropdown when clicking outside
            const mobileMenu = document.getElementById('mobileHeaderDropdownMenu') || document.querySelector('.mobile-header-dropdown');
            const mobileMenuBtn = document.getElementById('btnMobileHeaderMenu');
            if (mobileMenu && mobileMenu.classList.contains('show')) {
                if (!mobileMenu.contains(e.target) && !e.target.closest('#btnMobileHeaderMenu')) {
                    mobileMenu.classList.remove('show');
                    if (mobileMenuBtn) mobileMenuBtn.setAttribute('aria-expanded', 'false');
                }
            }
        });

        // Integrate Bootstrap Settings Modal with Overlay FSM
        const settingsModalEl = document.getElementById('chatSettingsModal');
        if (settingsModalEl) {
            settingsModalEl.addEventListener('show.bs.modal', function() {
                closeAllOverlays();
                activeOverlay = 'settings';
            });
            settingsModalEl.addEventListener('hidden.bs.modal', function() {
                if (activeOverlay === 'settings') {
                    activeOverlay = 'none';
                }
            });
        }
    });

    // ===================================================
    // FETCH MESSAGES & REAL-TIME PRESENCE POLLING
    // ===================================================
    let pendingInitialFetch = false;
    let pollStartedAt = 0;
    let pollAbort = null;
    function fetchMessages(isInitial = false, forceFull = false) {
        if (isPolling) {
            // Watchdog: a hung request must never block sync forever.
            if (Date.now() - pollStartedAt > 9000 && pollAbort) { try { pollAbort.abort(); } catch(e) {} }
            if (isInitial) pendingInitialFetch = true;
            schedulePoll(1200);
            return;
        }
        isPolling = true;
        pollStartedAt = Date.now();
        pollCount++;
        // Every ~30s do a full reconcile so any missed message self-heals.
        const fullSync = forceFull || isInitial || (pollCount % 20 === 0);

        const params = new URLSearchParams();
        if (!fullSync && lastMessageId > 0) params.append('after_id', lastMessageId);
        params.append('_ts', Date.now());
        params.append('current_user', activePersona);
        params.append('is_typing', userIsTyping ? '1' : '0');
        params.append('active_status', userActiveStatus ? '1' : '0');
        params.append('read_receipts', userReadReceipts ? '1' : '0');

        const url = '{{ route("chat.messages") }}?' + params.toString();

        const _ctl = new AbortController(); pollAbort = _ctl; const _to = setTimeout(() => _ctl.abort(), 8000);
        fetch(url, {
            signal: _ctl.signal,
            cache: 'no-store',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => {
            if (res.status === 403) {
                window.location.reload();
                return null;
            }
            return res.json();
        })
        .then(data => {
            clearTimeout(_to);
            isPolling = false; pollAbort = null;
            pollBackoffMs = 1500;
            schedulePoll(document.hidden ? 15000 : 1500);
            if (pendingInitialFetch) { pendingInitialFetch = false; setTimeout(() => fetchMessages(true), 50); }
            if (!data) return;

            // 1. Sync other user's presence & typing
            const statusEl = document.getElementById('presenceStatusText');
            const pulseEl = document.getElementById('presencePulse');
            const typingBubble = document.getElementById('typingIndicator');

            if (data.other_presence) {
                const op = data.other_presence;
                if (op.is_typing) {
                    if (statusEl) {
                        statusEl.textContent = op.status_text || 'typing...';
                        statusEl.className = 'text-info fw-semibold';
                    }
                    if (typingBubble) typingBubble.classList.remove('d-none');
                    if (pulseEl) pulseEl.classList.remove('d-none');
                } else if (op.is_online) {
                    if (statusEl) {
                        statusEl.textContent = op.status_text || 'Active now';
                        statusEl.className = 'text-emerald-400 fw-semibold';
                    }
                    if (typingBubble) typingBubble.classList.add('d-none');
                    if (pulseEl) pulseEl.classList.remove('d-none');
                } else {
                    if (statusEl) {
                        statusEl.textContent = op.status_text || 'Offline';
                        statusEl.className = 'fw-semibold'; statusEl.style.opacity='0.75';
                    }
                    if (typingBubble) typingBubble.classList.add('d-none');
                    if (pulseEl) pulseEl.classList.add('d-none');
                }
            }

            // 2. Sync pinned message
            if (data.pinned_message) {
                currentPinnedMessage = data.pinned_message;
                showPinnedBanner(data.pinned_message);
            } else if (!data.pinned_message && currentPinnedMessage) {
                currentPinnedMessage = null;
                hidePinnedBanner();
            }

            // 3. Process live updated messages (reactions, edits, deletions, receipts)
            if (data.updated_messages && data.updated_messages.length > 0) {
                data.updated_messages.forEach(updatedMsg => {
                    updateExistingMessage(updatedMsg);
                });
            }

            // 4. Process new messages
            const loadingChat = document.getElementById('loadingChat');
            if (loadingChat) loadingChat.classList.add('d-none');

            if (isInitial && (!data.messages || data.messages.length === 0) && !document.querySelector('#messagesStream .message-row')) {
                const emptyChat = document.getElementById('emptyChat');
                if (emptyChat) { emptyChat.classList.remove('d-none'); emptyChat.classList.add('d-flex'); }
                return;
            }

            if (data.messages && data.messages.length > 0) {
                const emptyChat = document.getElementById('emptyChat');
                if (emptyChat) emptyChat.classList.add('d-none'); emptyChat.classList.remove('d-flex');
                let hasNewFromOther = false;

                // On initial load, detect the first unread/unseen message from the other participant
                let firstUnreadMsgId = null;
                if (isInitial) {
                    for (const m of data.messages) {
                        if (m.is_deleted) continue;
                        const isFromOther = (m.sender_name || '').trim().toLowerCase() !== (activePersona || '').trim().toLowerCase();
                        if (isFromOther && !m.is_read) {
                            firstUnreadMsgId = m.id;
                            break;
                        }
                    }
                }

                data.messages.forEach(msg => {
                    if (msg.is_deleted) return;
                    if (!document.getElementById('msg-' + msg.id)) {

                        // Insert visual unread indicator divider before the first unseen message
                        if (isInitial && firstUnreadMsgId && msg.id === firstUnreadMsgId) {
                            const stream = document.getElementById('messagesStream');
                            if (stream && !stream.querySelector('#unreadMessagesDivider')) {
                                const unreadDivider = document.createElement('div');
                                unreadDivider.id = 'unreadMessagesDivider';
                                unreadDivider.className = 'unread-messages-divider';
                                unreadDivider.innerHTML = `<span><i class="fas fa-arrow-down me-1"></i> New Entries</span>`;
                                stream.appendChild(unreadDivider);
                            }
                        }

                        try { renderMessage(msg); } catch(e) { console.error('render failed', msg.id, e); return; }
                        if (!isInitial && msg.id > lastMessageId && msg.sender_name !== activePersona) {
                            hasNewFromOther = true;
                        }
                    }
                    if (msg.id > lastMessageId) lastMessageId = msg.id;
                });

                if (hasNewFromOther) {
                    playNotificationChime();
                    showBrowserNotification();
                }

                if (isInitial) {
                    // Start directly at unseen/new message or bottom with zero scroll-down animation
                    const container = document.getElementById('chatContainer');
                    if (container) {
                        container.style.scrollBehavior = 'auto';
                        if (firstUnreadMsgId) {
                            const unreadTarget = document.getElementById('unreadMessagesDivider') || document.getElementById('msg-' + firstUnreadMsgId);
                            if (unreadTarget) {
                                container.scrollTop = Math.max(0, unreadTarget.offsetTop - 50);
                            } else {
                                container.scrollTop = container.scrollHeight;
                            }
                        } else {
                            container.scrollTop = container.scrollHeight;
                        }
                        // Restore smooth scroll for subsequent interactions
                        setTimeout(() => {
                            container.style.scrollBehavior = '';
                        }, 120);
                    }
                } else if (isNearBottom()) {
                    scrollToBottom(true);
                }
            }
        })
        .catch(err => {
            clearTimeout(_to);
            isPolling = false; pollAbort = null;
            pollBackoffMs = Math.min(pollBackoffMs * 2, 10000);
            schedulePoll(pollBackoffMs);
            console.error('Polling error:', err);
            const lc=document.getElementById('loadingChat');
            if(lc && !document.querySelector('#messagesStream .message-row')){ lc.classList.remove('d-none'); lc.innerHTML='<p class="small text-center py-3">Messages could not be loaded. <button type="button" class="btn btn-sm btn-primary ms-1" onclick="location.reload()">Retry</button></p>'; }
            if (pendingInitialFetch) { pendingInitialFetch = false; setTimeout(() => fetchMessages(true), 1000); }
        });
    }

    let lastRenderedDate = '';
    let lastRenderedSender = null;
    let lastRenderedRowEl = null;
    let typingPingTimer = null;

    function handleMessageInput(textarea) {
        if (!textarea) return;
        saveDraft();
        autoResizeTextarea(textarea);
        updateInputBlurState();
        const btnSend = document.getElementById('btnMainSend');
        const _fi=document.getElementById('attachmentInput'); const hasText = textarea.value.trim().length > 0 || !!(_fi && _fi.files.length);

        if (btnSend) {
            btnSend.disabled = !hasText;
            if (hasText) {
                btnSend.classList.remove('btn-send-disabled');
                btnSend.classList.add('btn-send-active');
            } else {
                btnSend.classList.add('btn-send-disabled');
                btnSend.classList.remove('btn-send-active');
            }
        }

        // Heartbeat typing state
        const wasTyping = userIsTyping;
        userIsTyping = hasText;

        if (typingTimer) clearTimeout(typingTimer);
        typingTimer = setTimeout(() => {
            userIsTyping = false;
        }, 2800);

        // Immediate ping when typing starts so other user sees it in <100ms
        if (!wasTyping && hasText) {
            if (typingPingTimer) clearTimeout(typingPingTimer);
            typingPingTimer = setTimeout(() => {
                fetchMessages(false);
            }, 80);
        }
    }

    function copyMessageText(id) {
        const el = document.getElementById('msg-' + id);
        if (!el) return;
        const textEl = el.querySelector('.message-text');
        if (!textEl) return;
        navigator.clipboard.writeText(textEl.innerText).then(() => {
            const btn = el.querySelector('.btn-bubble-copy');
            if (btn) {
                btn.innerHTML = '<i class="fas fa-check text-success"></i>';
                setTimeout(() => {
                    btn.innerHTML = '<i class="far fa-copy"></i>';
                }, 1500);
            }
        }).catch(err => console.error('Copy failed:', err));
    }

    // ===================================================
    // IN-PLACE UPDATE FOR EXISTING MESSAGES
    // ===================================================
    function updateExistingMessage(msg) {
        const row = document.getElementById('msg-' + msg.id);
        if (!row) return;

        // If message is deleted, completely remove it from view with zero trace
        if (msg.is_deleted) {
            removeMessageElement(row);
            if (currentPinnedMessage && currentPinnedMessage.id == msg.id) {
                currentPinnedMessage = null;
                hidePinnedBanner();
            }
            return;
        }

        const bubble = row.querySelector('.message-bubble');
        if (!bubble) return;

        // Update message text & edited badge
        const textEl = row.querySelector('.message-text');
        if (textEl) {
            textEl.innerHTML = escapeHtml(msg.message).replace(/\n/g, '<br>');
        }

        let editedBadge = row.querySelector('.edited-badge');
        if (msg.is_edited && !editedBadge) {
            const metaEl = row.querySelector('.bubble-meta');
            if (metaEl) {
                const span = document.createElement('span');
                span.className = 'edited-badge ms-1';
                span.textContent = '(edited)';
                metaEl.insertBefore(span, metaEl.querySelector('.delivery-icon'));
            }
        }

        // Update read receipt icon
        const deliveryIcon = row.querySelector('.delivery-icon');
        if (deliveryIcon) {
            if (msg.is_read) {
                deliveryIcon.className = 'fas fa-check-double ms-1 delivery-icon text-info';
                deliveryIcon.title = 'Read';
            } else {
                deliveryIcon.className = 'fas fa-check-double ms-1 delivery-icon text-muted';
                deliveryIcon.title = 'Delivered';
            }
        }

        // Update reactions bar
        let reactionsWrap = row.querySelector('.bubble-reactions');
        const reactionsHtml = buildReactionsHtml(msg);
        if (reactionsHtml) {
            if (!reactionsWrap) {
                reactionsWrap = document.createElement('div');
                reactionsWrap.className = 'bubble-reactions';
                bubble.appendChild(reactionsWrap);
            }
            reactionsWrap.innerHTML = reactionsHtml;
        } else if (reactionsWrap) {
            reactionsWrap.remove();
        }
    }

    function buildReactionsHtml(msg) {
        if (!msg.reactions || Object.keys(msg.reactions).length === 0) return '';
        let html = '';
        for (const [emoji, users] of Object.entries(msg.reactions)) {
            if (users && users.length > 0) {
                const hasReacted = users.includes(activePersona);
                html += `
                    <button type="button" class="reaction-pill ${hasReacted ? 'active' : ''}" onclick="toggleReaction(${msg.id}, '${emoji}')" title="${escapeHtml(users.join(', '))}">
                        <span class="reaction-emoji">${emoji}</span>
                        <span class="reaction-count">${users.length}</span>
                    </button>
                `;
            }
        }
        return html;
    }

    // ===================================================
    // RENDER SINGLE MESSAGE
    // ===================================================
    function renderMessage(msg) {
        if (!msg || msg.is_deleted) return;

        const existingRow = document.getElementById('msg-' + msg.id);
        if (existingRow) {
            updateExistingMessage(msg);
            return;
        }

        const stream = document.getElementById('messagesStream');
        if (!stream) return;

        const msgSender = (msg.sender_name || '').trim();
        const currentSender = (activePersona || '').trim();
        const isSentByMe = (msgSender.toLowerCase() === currentSender.toLowerCase());
        const currentDateLabel = msg.date_label || 'Today';

        // Date divider: strictly day-wise, ensure at most ONE divider per calendar date in stream
        if (currentDateLabel !== lastRenderedDate) {
            const existingDivider = stream.querySelector(`.date-divider[data-date="${currentDateLabel}"]`);
            if (!existingDivider) {
                const div = document.createElement('div');
                div.className = 'date-divider';
                div.dataset.date = currentDateLabel;
                div.innerHTML = `<span>${escapeHtml(currentDateLabel)}</span>`;
                stream.appendChild(div);
            }
            lastRenderedDate = currentDateLabel;
            lastRenderedSender = null;
            lastRenderedRowEl = null;
        }

        const isConsecutive = (lastRenderedSender !== null && lastRenderedSender === msgSender && lastRenderedRowEl !== null);
        const rowClass = isSentByMe ? 'sender-1-row' : 'sender-2-row';
        const avatarClass = isSentByMe ? 'avatar-sender-1' : 'avatar-sender-2';
        const initial = (msgSender || 'U').charAt(0).toUpperCase();

        if (isConsecutive) {
            const prevAvatar = lastRenderedRowEl.querySelector('.bubble-avatar');
            if (prevAvatar) prevAvatar.classList.add('avatar-hidden');
            if (lastRenderedRowEl.classList.contains('group-last')) {
                lastRenderedRowEl.classList.remove('group-last');
                lastRenderedRowEl.classList.add('group-middle');
            } else if (lastRenderedRowEl.classList.contains('group-single')) {
                lastRenderedRowEl.classList.remove('group-single');
                lastRenderedRowEl.classList.add('group-first');
            }
        }

        const msgDiv = document.createElement('div');
        msgDiv.className = `message-row ${rowClass} ${isConsecutive ? 'group-last group-consecutive' : 'group-single'}`;
        msgDiv.id = `msg-${msg.id}`;
        msgDiv.dataset.id = msg.id;
        msgDiv.dataset.sender = msgSender;
        msgDiv.dataset.date = currentDateLabel;

        const formattedText = escapeHtml(msg.message).replace(/\n/g, '<br>');

        const senderNameHtml = !isConsecutive ? `
            <div class="bubble-sender-name">
                ${escapeHtml(msgSender)}
            </div>
        ` : '';

        const avatarHtml = `
            <div class="bubble-avatar ${avatarClass}" title="${escapeHtml(msgSender)}">
                ${initial}
            </div>
        `;

        // Reply quote preview inside bubble
        let replyQuoteHtml = '';
        if (msg.reply_to_text) {
            replyQuoteHtml = `
                <div class="bubble-reply-preview" onclick="scrollToMessage(${msg.reply_to_id})">
                    <div class="reply-sender text-truncate">${escapeHtml(msg.reply_to_sender || 'Participant')}</div>
                    <div class="reply-text text-truncate">${escapeHtml(msg.reply_to_text)}</div>
                </div>
            `;
        }

        // Reactions counter pills
        const reactionsHtml = buildReactionsHtml(msg);
        const reactionsWrapHtml = reactionsHtml ? `<div class="bubble-reactions">${reactionsHtml}</div>` : '';

        // Delivery icon
        let deliveryIconHtml = '';
        if (isSentByMe) {
            const isRead = msg.is_read;
            deliveryIconHtml = `<i class="fas fa-check-double ms-1 delivery-icon ${isRead ? 'text-info' : 'text-muted'}" title="${isRead ? 'Read' : 'Delivered'}"></i>`;
        }

        const editedLabelHtml = msg.is_edited ? '<span class="edited-badge ms-1">(edited)</span>' : '';

        // Bubble Action Buttons (BESIDE bubble: Instagram DM style)
        const isPinned = msg.is_pinned;
        const emojiBtnHtml = `
            <button type="button" class="btn-bubble-action btn-bubble-react" onclick="showQuickReactions(${msg.id}, event)" title="React with emoji" aria-label="React">
                <i class="far fa-smile"></i>
            </button>
        `;
        const replyBtnHtml = `
            <button type="button" class="btn-bubble-action btn-bubble-reply" onclick="replyToMessage(${msg.id}, '${escapeJs(msgSender)}', '${escapeJs(msg.message)}')" title="Reply" aria-label="Reply">
                <i class="fas fa-reply"></i>
            </button>
        `;
        const moreDropdownHtml = `
            <div class="dropdown d-inline">
                <button type="button" class="btn-bubble-action" data-bs-toggle="dropdown" aria-expanded="false" title="More" aria-label="More">
                    <i class="fas fa-ellipsis-h"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-dark shadow-sm border telegram-dropdown-menu">
                    <li>
                        <a class="dropdown-item py-1.5" href="javascript:void(0)" onclick="copyMessageText('${msg.id}')">
                            <i class="far fa-copy me-2 text-muted"></i> Copy Text
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-1.5" href="javascript:void(0)" onclick="forwardMessage(${msg.id}, '${escapeJs(msg.message)}')">
                            <i class="fas fa-share me-2 text-info"></i> Forward
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-1.5" href="javascript:void(0)" onclick="togglePinMessage(${msg.id})">
                            <i class="fas fa-thumbtack me-2 text-warning"></i> ${isPinned ? 'Unpin Message' : 'Pin Message'}
                        </a>
                    </li>
                    ${isSentByMe ? `
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <a class="dropdown-item py-1.5" href="javascript:void(0)" onclick="startEditMessage(${msg.id}, '${escapeJs(msg.message)}')">
                            <i class="fas fa-pencil-alt me-2 text-primary"></i> Edit Message
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-1.5 text-danger" href="javascript:void(0)" onclick="unsendMessage(${msg.id})">
                            <i class="fas fa-trash-alt me-2"></i> Unsend for Everyone
                        </a>
                    </li>
                    ` : ''}
                </ul>
            </div>
        `;

        // Sent (right-aligned): actions on LEFT, order: More (⋮), Reply (↩), Emoji (☺)
        // Received (left-aligned): actions on RIGHT, order: Emoji (☺), Reply (↩), More (⋮)
        const actionsInnerHtml = isSentByMe
            ? `${moreDropdownHtml}${replyBtnHtml}${emojiBtnHtml}`
            : `${emojiBtnHtml}${replyBtnHtml}${moreDropdownHtml}`;

        const actionsHtml = `
            <div class="bubble-quick-actions opacity-0 group-hover:opacity-100 transition-opacity">
                ${actionsInnerHtml}
            </div>
        `;

        msgDiv.innerHTML = `
            <div class="message-wrapper">
                ${avatarHtml}
                <div class="bubble-actions-row group flex items-center ${isSentByMe ? 'flex-row-reverse' : ''}">
                    <div class="message-bubble position-relative">
                        ${senderNameHtml}
                        ${replyQuoteHtml}
                        ${msg.attachment_name ? (String(msg.attachment_mime||'').startsWith('video/')
                            ? `<video controls preload="metadata" src="/work-notes/attachment/${msg.id}" style="max-width:300px;width:100%;border-radius:12px;display:block;margin-bottom:6px"></video>`
                            : String(msg.attachment_mime||'').startsWith('audio/')
                            ? `<audio controls src="/work-notes/attachment/${msg.id}" style="max-width:260px;display:block;margin-bottom:6px"></audio>`
                            : String(msg.attachment_mime||'').startsWith('image/')
                            ? `<a href="/work-notes/attachment/${msg.id}" target="_blank" rel="noopener"><img src="/work-notes/attachment/${msg.id}" alt="${escapeHtml(msg.attachment_name)}" style="max-width:260px;width:100%;border-radius:12px;display:block;margin-bottom:6px"></a>`
                            : `<a href="/work-notes/attachment/${msg.id}" target="_blank" rel="noopener" class="d-flex align-items-center gap-2 text-decoration-none mb-1" style="color:inherit"><i class="fas fa-file-alt fa-lg"></i><span style="word-break:break-all">${escapeHtml(msg.attachment_name)}</span></a>`) : ''}
                        <div class="message-text" style="font-size: 0.95rem; line-height: 1.45; word-break: break-word;">
                            ${formattedText}
                        </div>
                        <div class="bubble-meta">
                            <span>${escapeHtml(msg.formatted_time || '')}</span>
                            ${editedLabelHtml}
                            ${deliveryIconHtml}
                        </div>
                        ${reactionsWrapHtml}
                    </div>
                    ${actionsHtml}
                </div>
            </div>
        `;

        // Attach Gestures: Double-Tap to ❤️ (mobile & desktop) and Mobile Swipe-to-Reply
        attachBubbleGestures(msgDiv, msg);

        stream.appendChild(msgDiv);
        lastRenderedSender = msgSender;
        lastRenderedRowEl = msgDiv;
    }

    function attachBubbleGestures(msgDiv, msg) {
        const bubble = msgDiv.querySelector('.message-bubble');
        if (!bubble || msg.is_deleted) return;

        let lastTapTime = 0;
        let lastTouchTime = 0;

        // Desktop double click
        bubble.addEventListener('click', function(e) {
            if (e.target.closest('.bubble-quick-actions') || e.target.closest('.reaction-pill') || e.target.closest('.bubble-reply-preview') || e.target.closest('.dropdown-menu')) {
                return;
            }
            const now = Date.now();
            if (now - lastTapTime < 350) {
                toggleReaction(msg.id, '❤️');
                showHeartBurst(bubble);
                lastTapTime = 0;
            } else {
                lastTapTime = now;
            }
        });

        // Mobile Swipe-to-reply gesture and mobile double tap
        let touchStartX = 0;
        let touchStartY = 0;
        let swipeDistance = 0;

        bubble.addEventListener('touchstart', function(e) {
            if (e.touches.length === 1) {
                touchStartX = e.touches[0].clientX;
                touchStartY = e.touches[0].clientY;
                swipeDistance = 0;
            }
        }, { passive: true });

        bubble.addEventListener('touchmove', function(e) {
            if (e.touches.length === 1) {
                const currentX = e.touches[0].clientX;
                const currentY = e.touches[0].clientY;
                const deltaX = currentX - touchStartX;
                const deltaY = currentY - touchStartY;

                // Only horizontal rightward swipe
                if (deltaX > 10 && Math.abs(deltaY) < 30) {
                    swipeDistance = Math.min(deltaX, 80);
                    bubble.style.transform = `translateX(${swipeDistance}px)`;
                    bubble.style.transition = 'none';
                }
            }
        }, { passive: true });

        bubble.addEventListener('touchend', function(e) {
            if (swipeDistance > 45) {
                replyToMessage(msg.id, msg.sender_name, msg.message);
                bubble.style.transition = 'transform 0.25s ease';
                bubble.style.transform = 'translateX(0)';
                swipeDistance = 0;
                return;
            }
            bubble.style.transition = 'transform 0.25s ease';
            bubble.style.transform = 'translateX(0)';
            swipeDistance = 0;

            if (e.target.closest('.bubble-quick-actions') || e.target.closest('.reaction-pill') || e.target.closest('.bubble-reply-preview') || e.target.closest('.dropdown-menu')) {
                return;
            }
            const now = Date.now();
            if (now - lastTouchTime < 350) {
                toggleReaction(msg.id, '❤️');
                showHeartBurst(bubble);
                lastTouchTime = 0;
                msgDiv.classList.remove('mobile-active');
            } else {
                lastTouchTime = now;
                setTimeout(() => {
                    if (Date.now() - lastTouchTime >= 330 && lastTouchTime !== 0) {
                        const wasActive = msgDiv.classList.contains('mobile-active');
                        document.querySelectorAll('#messagesStream .message-row.mobile-active').forEach(r => {
                            if (r !== msgDiv) r.classList.remove('mobile-active');
                        });
                        msgDiv.classList.toggle('mobile-active', !wasActive);
                    }
                }, 340);
            }
        }, { passive: true });
    }

    // ===================================================
    // SEND MESSAGE (NEW MESSAGE OR EDIT SUBMIT)
    // ===================================================
    let isSending = false;

    function onAttachmentSelected(el){ if(el.files.length){ const f=el.files[0]; if(f.size>8*1024*1024){alert('File must be 8 MB or smaller.'); el.value=''; return;} const chip=document.getElementById('attachmentChip'); if(chip){chip.classList.remove('d-none'); document.getElementById('attachmentChipName').textContent=f.name;} const inp=document.getElementById('messageInput'); if(inp){handleMessageInput(inp); inp.focus();} } }
    function clearAttachment(){ const el=document.getElementById('attachmentInput'); if(el) el.value=''; const chip=document.getElementById('attachmentChip'); if(chip) chip.classList.add('d-none'); const inp=document.getElementById('messageInput'); if(inp) handleMessageInput(inp); }
    let searchMatches=[], searchIdx=-1;
    function jumpSearch(dir){ if(!searchMatches.length) return; searchIdx=(searchIdx+dir+searchMatches.length)%searchMatches.length; searchMatches[searchIdx].scrollIntoView({behavior:'smooth',block:'center'}); const badge=document.getElementById('searchResultsBadge'); if(badge) badge.textContent=(searchIdx+1)+' / '+searchMatches.length; }
    function sendMessage(senderName) {
        if (isSending) return;

        const input = document.getElementById('messageInput');
        const text = input.value.trim();
        const fileInput = document.getElementById('attachmentInput');
        const attachFile = (!editingMessageId && fileInput && fileInput.files.length) ? fileInput.files[0] : null;
        if (attachFile && attachFile.size > 8*1024*1024) { alert('File must be 8 MB or smaller.'); return; }

        if (!text && !attachFile) {
            input.focus();
            return;
        }

        const sendBtn = document.getElementById('btnMainSend');
        if (sendBtn) {
            sendBtn.disabled = true;
            sendBtn.classList.add('opacity-50');
        }

        isSending = true;

        // If in EDIT mode
        if (editingMessageId) {
            const targetId = editingMessageId;
            cancelEdit();

            fetch('{{ route("chat.edit") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    message_id: targetId,
                    id: targetId,
                    message: text
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success' && data.message) {
                    updateExistingMessage(data.message);
                }
            })
            .catch(err => console.error('Edit error:', err))
            .finally(() => {
                isSending = false;
                const inp = document.getElementById('messageInput');
                if (inp) handleMessageInput(inp);
                if (sendBtn) sendBtn.classList.remove('opacity-50');
            });
            return;
        }

        // Normal SEND mode
        const currentReply = replyingTo ? { ...replyingTo } : null;
        input.value = '';
        userIsTyping = false;
        autoResizeTextarea(input);
        handleMessageInput(input);
        cancelReply();
        input.focus();

        const fd = new FormData();
        fd.append('message', text);
        fd.append('sender_name', senderName);
        if (currentReply) { fd.append('reply_to_id', currentReply.id); fd.append('reply_to_text', currentReply.text||''); fd.append('reply_to_sender', currentReply.sender||''); }
        if (attachFile) fd.append('attachment', attachFile);
        fetch('{{ route("chat.send") }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            body: fd
        })
        .then(async res => { const data = await res.json().catch(()=>({})); if(!res.ok || data.status!=='success'){ const errs=data.errors?Object.values(data.errors).flat().join('\n'):(data.message||data.error||('Send failed ('+res.status+')')); throw new Error(errs);} return data; })
        .then(data => {
            clearAttachment();
            clearDraft();
            if (data.status === 'success' && data.message) {
                if (data.message.id > lastMessageId) {
                    lastMessageId = data.message.id;
                    const emptyChat = document.getElementById('emptyChat');
                    if (emptyChat) emptyChat.classList.add('d-none'); emptyChat.classList.remove('d-flex');
                    renderMessage(data.message);
                    scrollToBottom(true);
                }
            }
        })
        .catch(err => {
            console.error('Send message error:', err); alert(err.message||'Message could not be sent.');
            input.value = text;
            autoResizeTextarea(input);
            handleMessageInput(input);
        })
        .finally(() => {
            isSending = false;
            const inp = document.getElementById('messageInput');
            if (inp) handleMessageInput(inp);
            if (sendBtn) sendBtn.classList.remove('opacity-50');
        });
    }

    function isNearBottom() {
        const container = document.getElementById('chatContainer');
        if (!container) return true;
        return container.scrollHeight - container.scrollTop - container.clientHeight < 150;
    }

    function scrollToBottom(smooth = true) {
        const container = document.getElementById('chatContainer');
        if (!container) return;
        container.scrollTo({
            top: container.scrollHeight,
            behavior: smooth ? 'smooth' : 'auto'
        });
    }

    function confirmClearChat() {
        if (!confirm('Are you sure you want to clear all work notes?')) {
            return;
        }

        fetch('{{ route("chat.clear") }}', {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                document.getElementById('messagesStream').innerHTML = '';
                lastRenderedDate = '';
                lastRenderedSender = null;
                lastRenderedRowEl = null;
                const emptyChat = document.getElementById('emptyChat');
                if (emptyChat) emptyChat.classList.remove('d-none'); emptyChat.classList.add('d-flex');
                lastMessageId = 0;
                hidePinnedBanner();
            }
        });
    }

    function escapeHtml(string) {
        if (!string) return '';
        return String(string)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function escapeJs(string) {
        if (!string) return '';
        return String(string)
            .replace(/\\/g, '\\\\')
            .replace(/'/g, "\\'")
            .replace(/"/g, '\\"')
            .replace(/\n/g, '\\n')
            .replace(/\r/g, '\\r');
    }

    // Mobile Visual Viewport & Keyboard Handling
    if (window.visualViewport) {
        window.visualViewport.addEventListener('resize', function() {
            const chatContainer = document.getElementById('chatContainer');
            if (chatContainer) {
                const activeEl = document.activeElement;
                if (activeEl && activeEl.id === 'messageInput') {
                    setTimeout(() => {
                        chatContainer.scrollTop = chatContainer.scrollHeight;
                    }, 50);
                }
            }
        });
    }

    /* ===== Saved notes + flip ===== */
    let editingNoteId = null, notesSearchTimer = null;
    function flipToChat(){ document.getElementById('notesPanel').classList.add('d-none'); const c=document.getElementById('chatMainCard'); c.classList.remove('d-none'); const inp=document.getElementById('messageInput'); if(inp) inp.focus(); const cont=document.getElementById('chatContainer'); if(cont) cont.scrollTop=cont.scrollHeight; }
    function flipToNotes(){ document.getElementById('chatMainCard').classList.add('d-none'); document.getElementById('notesPanel').classList.remove('d-none'); loadNotes(document.getElementById('notesSearch').value); }
    function escHtml(s){ const d=document.createElement('div'); d.textContent=s||''; return d.innerHTML; }
    function loadNotes(q){
        clearTimeout(notesSearchTimer);
        notesSearchTimer=setTimeout(()=>{
            fetch('{{ route('chat.notes.index') }}?q='+encodeURIComponent(q||''),{headers:{'X-Requested-With':'XMLHttpRequest','Accept':'application/json'}})
            .then(r=>r.json()).then(data=>{
                const list=document.getElementById('notesList'); const notes=data.notes||[];
                document.getElementById('notesCount').textContent=notes.length+' saved note'+(notes.length===1?'':'s');
                document.getElementById('notesEmpty').classList.toggle('d-none',notes.length>0);
                list.innerHTML=notes.map(n=>`<div class="wn-note"><div class="d-flex justify-content-between gap-2"><div class="wn-note-title">${escHtml(n.title)||'Untitled'}</div><div class="flex-shrink-0"><button type="button" class="btn btn-sm btn-outline-primary" onclick="editNote(${n.id})" title="Edit"><i class="fas fa-pen"></i></button> <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteNote(${n.id})" title="Delete"><i class="fas fa-trash"></i></button></div></div><div class="wn-note-body mt-1">${escHtml(n.body)}</div><div class="wn-note-meta mt-2">${escHtml(n.updated_label)}</div></div>`).join('');
                window._wnNotes=notes;
            }).catch(()=>{});
        },250);
    }
    function newNote(){ editingNoteId=null; document.getElementById('noteTitle').value=''; document.getElementById('noteBody').value=''; document.getElementById('noteEditor').classList.remove('d-none'); document.getElementById('noteTitle').focus(); }
    function editNote(id){ const n=(window._wnNotes||[]).find(x=>x.id===id); if(!n)return; editingNoteId=id; document.getElementById('noteTitle').value=n.title||''; document.getElementById('noteBody').value=n.body||''; document.getElementById('noteEditor').classList.remove('d-none'); document.getElementById('noteTitle').focus(); }
    function cancelNote(){ editingNoteId=null; document.getElementById('noteEditor').classList.add('d-none'); }
    function saveNote(){
        const title=document.getElementById('noteTitle').value.trim(), body=document.getElementById('noteBody').value.trim();
        if(!title&&!body){ alert('Note is empty.'); return; }
        const url=editingNoteId? '{{ url('/work-notes/notes') }}/'+editingNoteId : '{{ route('chat.notes.store') }}';
        fetch(url,{method:editingNoteId?'PUT':'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}','X-Requested-With':'XMLHttpRequest','Accept':'application/json'},body:JSON.stringify({title,body})})
        .then(r=>r.json().then(d=>({ok:r.ok,d}))).then(({ok,d})=>{ if(!ok){alert(d.error||'Could not save note.');return;} cancelNote(); loadNotes(document.getElementById('notesSearch').value); })
        .catch(()=>alert('Could not save note.'));
    }
    function deleteNote(id){ if(!confirm('Delete this note permanently?'))return;
        fetch('{{ url('/work-notes/notes') }}/'+id,{method:'DELETE',headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','X-Requested-With':'XMLHttpRequest','Accept':'application/json'}})
        .then(()=>loadNotes(document.getElementById('notesSearch').value)).catch(()=>{});
    }

</script>
@endsection
