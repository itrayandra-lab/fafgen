{{-- Mode Switcher Component --}}

@auth
    @php
        $modeService = app(\App\Services\ModeService::class);
        $availableModes = $modeService->getAvailableModesWithInfo(auth()->user());
        $currentMode = $modeService->getCurrentMode(auth()->user());
        $modeInfo = $modeService->getModeInfo($currentMode);
    @endphp

    @if(count($availableModes) > 1)
        <div class="mode-switcher-wrapper" style="position:relative;display:inline-block;">
            <button
                type="button"
                class="mode-btn"
                style="display:flex;align-items:center;gap:6px;padding:5px 12px;border-radius:6px;background:{{ $modeInfo['color'] }}15;border:1px solid {{ $modeInfo['color'] }}40;color:{{ $modeInfo['color'] }};font-weight:600;font-size:11px;cursor:pointer;text-transform:uppercase;letter-spacing:0.5px;"
                onclick="toggleModeDropdown(this)">
                <span>{{ $modeInfo['label'] }}</span>
                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" style="margin-left:2px;">
                    <path d="M6 9L12 15L18 9" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </button>

            <div class="mode-dropdown" style="display:none;position:absolute;top:calc(100% + 4px);right:0;min-width:200px;background:white;border-radius:10px;box-shadow:0 8px 30px rgba(0,0,0,0.15);z-index:9999;overflow:hidden;border:1px solid #e5e7eb;">
                <div style="padding:8px 14px;font-size:10px;color:#9ca3af;font-weight:600;text-transform:uppercase;letter-spacing:1px;border-bottom:1px solid #f3f4f6;">
                    Switch Mode
                </div>

                @foreach($availableModes as $mode => $info)
                    @php $isActive = ($mode === $currentMode); @endphp
                    <form method="POST" action="{{ route('mode.switch', $mode) }}" style="margin:0;">
                    @csrf
                    <button type="submit"
                       style="display:flex;align-items:center;gap:10px;padding:10px 14px;text-decoration:none;color:#374151;width:100%;border:none;text-align:left;font:inherit;cursor:pointer;background:{{ $isActive ? $info['color'] . '10' : 'none' }};">
                        <div style="width:8px;height:8px;border-radius:50%;background:{{ $info['color'] }};"></div>
                        <div style="flex:1;">
                            <div style="font-weight:600;font-size:13px;">{{ $info['label'] }}</div>
                            <div style="font-size:11px;color:#9ca3af;margin-top:1px;">{{ $info['description'] }}</div>
                        </div>
                        @if($isActive)
                            <span style="color:{{ $info['color'] }};">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                    <path d="M5 13L9 17L19 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        @endif
                    </button>
                    </form>
                @endforeach
            </div>
        </div>

        <script>
        function toggleModeDropdown(btn) {
            var dropdown = btn.nextElementSibling;
            dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
        }
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.mode-switcher-wrapper')) {
                document.querySelectorAll('.mode-dropdown').forEach(function(d) {
                    d.style.display = 'none';
                });
            }
        });
        </script>
    @endif
@endauth
