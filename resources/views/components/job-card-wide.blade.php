@props(['job'])

<div class="p-4 bg-white/15 rounded-xl flex gap-x-6-6">

    <div class="mr-4 flex items-center">
       <x-employer-logo/>
    </div>

    <div class="flex-1 flex flex-col">
        <a href="#" class="self-start text-sm">{{ $job->employer->name }}</a>

        <h3 class="font-bold text-xl mt-3">{{ $job->title }}</h3>
        <p class="text-gray-400 text-sm mt-auto">{{ $job->salary }}</p>
    </div>

    <div>
        @foreach ($job->tags as $tag)
            <x-tag :tag="$tag"/>
        @endforeach

    </div>

    

</div>