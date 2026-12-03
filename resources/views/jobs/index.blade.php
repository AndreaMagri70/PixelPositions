<x-layout>

    <div class="space-y-10">
        <section class="text-center pt-6">
            <h1 class="text-4xl font-bold">Let's Find Your Next Job</h1>

            <form action="" class="mt-6">
                <input type="text" placeholder="Web Developer..." class="rounded-xl bg-white/25 px-5 py-4 w-full max-w-xl">
            </form>

        </section>
        <section class="pt-10">
            <x-section-heading>FEATURED JOBS</x-section-heading>

            <div class="grid lg:grid-cols-3 gap-8 mt-6">
                @foreach ($jobs as $job)
                @if ($job->featured)
                <x-job-card :$job />
                @endif
                @endforeach
            </div>
        </section>

        <section>
            <x-section-heading>TAGS</x-section-heading>

            <div class="mt-6 space-x-1">
                @foreach ($tags as $tag)
                <x-tag :tag="$tag" />
                @endforeach

            </div>


        </section>

        <section>
            <x-section-heading>RECENT JOBS</x-section-heading>

            @foreach ($jobs as $job)
            <x-job-card-wide :job="$job" />
            @endforeach
        </section>
    </div>


</x-layout>