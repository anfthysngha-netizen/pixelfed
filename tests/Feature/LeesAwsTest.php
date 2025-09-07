<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\User;
use App\Models\LeesVideo;
use App\Services\LeesAwsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class LeesAwsTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $leesAwsService;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create();
        $this->leesAwsService = new LeesAwsService();
        
        // Mock S3 storage for testing
        Storage::fake('s3');
    }

    /** @test */
    public function it_can_upload_video_to_aws()
    {
        $this->actingAs($this->user);

        $videoFile = UploadedFile::fake()->create('test-video.mp4', 1024, 'video/mp4');
        $thumbnailFile = UploadedFile::fake()->image('thumbnail.jpg', 640, 480);

        $response = $this->postJson('/api/lees/upload', [
            'video' => $videoFile,
            'thumbnail' => $thumbnailFile,
            'description' => 'Test video upload',
            'hashtags' => ['test', 'aws'],
            'song' => 'Test Song',
            'is_public' => true,
            'is_sensitive' => false
        ]);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'message',
                    'video' => [
                        'id',
                        'user_id',
                        'video_url',
                        'thumbnail_url',
                        'description',
                        'hashtags',
                        'song',
                        'is_public',
                        'is_sensitive'
                    ],
                    'aws_data' => [
                        'video_size',
                        'thumbnail_size',
                        'backup_enabled'
                    ]
                ]);

        $this->assertDatabaseHas('lees_videos', [
            'user_id' => $this->user->id,
            'description' => 'Test video upload',
            'song' => 'Test Song'
        ]);
    }

    /** @test */
    public function it_can_get_video_feed()
    {
        $this->actingAs($this->user);

        // Create test videos
        LeesVideo::factory()->count(5)->create([
            'user_id' => $this->user->id,
            'is_public' => true
        ]);

        $response = $this->getJson('/api/lees/feed');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'videos' => [
                        '*' => [
                            'id',
                            'user_id',
                            'video_url',
                            'description',
                            'hashtags',
                            'likes_count',
                            'comments_count',
                            'views_count'
                        ]
                    ],
                    'pagination'
                ]);
    }

    /** @test */
    public function it_can_like_video()
    {
        $this->actingAs($this->user);

        $video = LeesVideo::factory()->create([
            'user_id' => $this->user->id,
            'is_public' => true
        ]);

        $response = $this->postJson('/api/lees/like', [
            'video_id' => $video->id
        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'liked' => true,
                    'likes_count' => 1
                ]);

        $this->assertDatabaseHas('lees_video_likes', [
            'video_id' => $video->id,
            'user_id' => $this->user->id
        ]);
    }

    /** @test */
    public function it_can_comment_on_video()
    {
        $this->actingAs($this->user);

        $video = LeesVideo::factory()->create([
            'user_id' => $this->user->id,
            'is_public' => true
        ]);

        $response = $this->postJson('/api/lees/comment', [
            'video_id' => $video->id,
            'comment' => 'Great video!'
        ]);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'message',
                    'comment' => [
                        'id',
                        'video_id',
                        'user_id',
                        'comment'
                    ]
                ]);

        $this->assertDatabaseHas('lees_video_comments', [
            'video_id' => $video->id,
            'user_id' => $this->user->id,
            'comment' => 'Great video!'
        ]);
    }

    /** @test */
    public function it_can_share_video()
    {
        $this->actingAs($this->user);

        $video = LeesVideo::factory()->create([
            'user_id' => $this->user->id,
            'is_public' => true
        ]);

        $response = $this->postJson('/api/lees/share', [
            'video_id' => $video->id
        ]);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'message',
                    'shares_count'
                ]);

        $this->assertDatabaseHas('lees_video_shares', [
            'video_id' => $video->id,
            'user_id' => $this->user->id
        ]);
    }

    /** @test */
    public function it_can_record_video_view()
    {
        $this->actingAs($this->user);

        $video = LeesVideo::factory()->create([
            'user_id' => $this->user->id,
            'is_public' => true
        ]);

        $response = $this->postJson('/api/lees/view', [
            'video_id' => $video->id
        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'View recorded'
                ]);

        $this->assertDatabaseHas('lees_video_views', [
            'video_id' => $video->id,
            'user_id' => $this->user->id
        ]);
    }

    /** @test */
    public function it_can_delete_video()
    {
        $this->actingAs($this->user);

        $video = LeesVideo::factory()->create([
            'user_id' => $this->user->id,
            'is_public' => true
        ]);

        $response = $this->deleteJson('/api/lees/video', [
            'video_id' => $video->id
        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Video deleted successfully'
                ]);

        $this->assertSoftDeleted('lees_videos', [
            'id' => $video->id
        ]);
    }

    /** @test */
    public function it_blocks_federation_requests()
    {
        // Test ActivityPub requests are blocked
        $response = $this->getJson('/.well-known/webfinger');
        $response->assertStatus(404)
                ->assertJson([
                    'error' => 'Federation disabled'
                ]);

        $response = $this->getJson('/.well-known/nodeinfo');
        $response->assertStatus(404);

        $response = $this->postJson('/f/inbox', []);
        $response->assertStatus(404);
    }

    /** @test */
    public function it_validates_video_upload_requirements()
    {
        $this->actingAs($this->user);

        // Test without video file
        $response = $this->postJson('/api/lees/upload', [
            'description' => 'Test without video'
        ]);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['video']);

        // Test with invalid file type
        $invalidFile = UploadedFile::fake()->create('test.txt', 1024, 'text/plain');
        
        $response = $this->postJson('/api/lees/upload', [
            'video' => $invalidFile,
            'description' => 'Test with invalid file'
        ]);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['video']);
    }

    /** @test */
    public function it_enforces_video_size_limits()
    {
        $this->actingAs($this->user);

        // Create a file larger than the limit (100MB)
        $largeFile = UploadedFile::fake()->create('large-video.mp4', 110000, 'video/mp4');

        $response = $this->postJson('/api/lees/upload', [
            'video' => $largeFile,
            'description' => 'Test large file'
        ]);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['video']);
    }

    /** @test */
    public function it_handles_hashtags_correctly()
    {
        $this->actingAs($this->user);

        $videoFile = UploadedFile::fake()->create('test-video.mp4', 1024, 'video/mp4');

        $response = $this->postJson('/api/lees/upload', [
            'video' => $videoFile,
            'description' => 'Test hashtags',
            'hashtags' => ['test', 'aws', 'pixelfed', 'lees']
        ]);

        $response->assertStatus(201);

        $video = LeesVideo::where('user_id', $this->user->id)->first();
        $this->assertCount(4, $video->hashtags);
        $this->assertContains('test', $video->hashtags);
        $this->assertContains('aws', $video->hashtags);
    }

    /** @test */
    public function it_respects_privacy_settings()
    {
        $this->actingAs($this->user);

        $privateVideo = LeesVideo::factory()->create([
            'user_id' => $this->user->id,
            'is_public' => false
        ]);

        $otherUser = User::factory()->create();
        $this->actingAs($otherUser);

        $response = $this->getJson("/api/lees/video/{$privateVideo->id}");
        $response->assertStatus(404);
    }
}