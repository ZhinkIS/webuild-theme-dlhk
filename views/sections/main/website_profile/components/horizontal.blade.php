<div class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-xs">
    <div class="grid grid-cols-1 {{ ($showVisionMissionBlock && !$isColumnMode) ? 'lg:grid-cols-12' : '' }} gap-6 lg:gap-8 items-start">
        <div class="{{ ($showVisionMissionBlock && !$isColumnMode) ? 'lg:col-span-5' : '' }} space-y-4">
            <div class="flex items-start gap-4">
                @if($showLogo)
                    @if(!empty($profileData['logo_url']))
                        <div class="size-14 sm:size-16 rounded-xl border border-slate-200 bg-slate-50 p-2 flex items-center justify-center shrink-0 overflow-hidden">
                            <img src="{{ $profileData['logo_url'] }}" alt="Logo {{ $profileData['display_name'] }}" class="size-full object-contain">
                        </div>
                    @else
                        <div class="size-14 sm:size-16 rounded-xl bg-primary/10 text-primary flex items-center justify-center shrink-0">
                            @include('themes.starter.components.icon', ['name' => 'building', 'class' => 'size-7'])
                        </div>
                    @endif
                @endif

                <div class="min-w-0 flex-1 space-y-1">
                    @if($title !== '')
                        <p class="text-xs font-semibold uppercase tracking-wider text-primary">{{ $title }}</p>
                    @endif
                    <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">{{ $profileData['display_name'] }}</h2>
                    @if(!empty($profileData['organization_name']) && $profileData['organization_name'] !== $profileData['display_name'])
                        <p class="text-sm font-semibold text-slate-700">{{ $profileData['organization_name'] }}</p>
                    @endif
                </div>
            </div>

            @if($showTagline && !empty($profileData['tagline']))
                <p class="text-sm text-slate-600 leading-relaxed">{{ $profileData['tagline'] }}</p>
            @endif

            @if($subtitle !== '')
                <p class="text-sm text-slate-500 leading-relaxed">{{ $subtitle }}</p>
            @endif

            @if($showButton)
                <div class="pt-1">
                    <a href="{{ $safeButtonUrl }}" class="btn btn-primary btn-sm">
                        <span>{{ $buttonText }}</span>
                        @include('themes.starter.components.icon', ['name' => 'arrow-right', 'class' => 'size-4'])
                    </a>
                </div>
            @endif
        </div>

        @if($showVisionMissionBlock)
            <div class="{{ $isColumnMode ? '' : 'lg:col-span-7' }} grid grid-cols-1 {{ ($profileData['has_vision'] && $profileData['has_mission'] && !$isColumnMode) ? 'sm:grid-cols-2' : '' }} gap-4">
                @if($profileData['has_vision'])
                    <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-5 space-y-2">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-primary">Visi</h3>
                        <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $profileData['vision'] }}</p>
                    </div>
                @endif

                @if($profileData['has_mission'])
                    <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-5 space-y-2.5">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-primary">Misi</h3>
                        @if($profileData['mission']['is_list'])
                            <ol class="space-y-2 text-sm text-slate-700 leading-relaxed">
                                @foreach($profileData['mission']['items'] as $idx => $missionItem)
                                    <li class="flex items-start gap-2.5">
                                        <span class="size-5 rounded-md bg-primary/10 text-primary text-[11px] font-bold flex items-center justify-center shrink-0 mt-0.5 tabular-nums">{{ $idx + 1 }}</span>
                                        <span class="flex-1">{{ $missionItem }}</span>
                                    </li>
                                @endforeach
                            </ol>
                        @else
                            <p class="text-sm text-slate-700 leading-relaxed">{{ $profileData['mission']['items'][0] }}</p>
                        @endif
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
