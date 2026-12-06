<?php

use App\Models\Employer;
use App\Models\Job;
use App\Models\Tag;

it('belongs to an employer', function () {
    $employer = Employer::factory()->create();
    $job = Job::factory()->create([
        'employer_id' => $employer->id,
    ]);

    expect($job->employer->is($employer))->toBeTrue();
});

it('can have tags', function () {
    $job = Job::factory()->create();

    $tag = Tag::create(['name' => 'Frontend']);
    $job->tags()->attach($tag);

    expect($job->tags)->toHaveCount(1);
});

it('creates an employer job with the submitted attributes', function () {
    $employer = Employer::factory()->create();

    $job = $employer->jobs()->create([
        'title' => 'Laravel Developer',
        'salary' => '50000',
        'location' => 'Rome',
        'schedule' => 'Full Time',
        'url' => 'https://example.com/jobs/laravel',
        'featured' => true,
    ]);

    $this->assertDatabaseHas('jobs', [
        'id' => $job->id,
        'employer_id' => $employer->id,
        'title' => 'Laravel Developer',
        'salary' => '50000',
        'location' => 'Rome',
        'schedule' => 'Full Time',
        'url' => 'https://example.com/jobs/laravel',
        'featured' => true,
    ]);
});
