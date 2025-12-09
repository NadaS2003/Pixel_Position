<?php

namespace Tests\Unit;

use App\Models\Employer;
use App\Models\Job;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;


class JobTest extends TestCase
{
    /**
     * A basic unit test example.
     */

    use RefreshDatabase;

    public function test_example(): void
    {
        $this->assertTrue(true);
    }
    public function test_belongs_to_employer()
    {
        // Arrange
        $employer = Employer::factory()->create();
        $job = Job::factory()->create([
            'employer_id' => $employer->id
        ]);

        // Act & Assert
        $this->assertTrue($job->employer->is($employer));
        $this->assertInstanceOf(Employer::class, $job->employer);
    }

    public function can_have_tags()
    {
        // Arrange
        $job = Job::factory()->create();
        $job->tag('Frontend');

        $this->assertCount(1, $job->tags);
        $this->assertEquals('Frontend', $job->tags->first()->name);
    }
}

//*************************Pest******************************
//it('belongs to an employer', function () {
//
//    //AAA
//
//    //Arrange
//    $employer = \App\Models\Employer::factory()->create();
//    $job = Job::factory()->create(
//        [
//            'employer_id' => $employer->id
//        ]
//    );
//
//    //Act and Assert
//    expect($job->employer->is($employer))->toBeTrue();
//
//
//    expect($job->employer)->toBeInstanceOf(\App\Models\Employer::class);
//});
