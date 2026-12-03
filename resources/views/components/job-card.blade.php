@props(['job'])

<div class="p-4 bg-white/15 rounded-xl flex flex-col text-center border border-transparent hover:border-blue-800 group">

    <div class="self-start text-sm">{{ $job->employer->name }}</div>
    <div class="py-8 font-bold">
        <h3 class="text-2xl group-hover:text-blue-600 ">{{ $job->title }}</h3>
        <p>{{ $job->salary }}</p>
    </div>

    <div id="wrapper" class="mt-auto flex items-end justify-between">
    <div class="flex items-center gap-2">
        @foreach ($job->tags as $tag)
            <x-tag :tag="$tag" size="small"/>
        @endforeach
    </div>

    <div>
        <x-employer-logo :width="50" />
    </div>
</div>

</div>