@foreach ($groups as $groupId => $groupName)
    @php $list = $modules->where('group', $groupId); @endphp
    @if ($list->isNotEmpty())
        <section class="sec">
            <h2>{{ $groupName }}</h2>
            <div class="grid">
                @foreach ($list as $m)
                    <x-module-card :module="$m" :favorites="$layout['fav']"/>
                @endforeach
            </div>
        </section>
    @endif
@endforeach
