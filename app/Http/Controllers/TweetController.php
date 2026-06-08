<?php

namespace App\Http\Controllers;

use App\Models\Tweet;
use Illuminate\Http\Request;

class TweetController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->input('tab', 'for-you');

        $query = Tweet::with(['user', 'media', 'likes', 'retweets'])
            ->whereNull('parent_id')
            ->where('audience', 'public');

        if ($tab === 'following') {
            $followingIds = request()->user()->following()->pluck('users.id');
            $query->whereIn('user_id', $followingIds);
        }

        return $query->latest()->paginate(20);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'content' => 'required|string|max:280',
            'parent_id' => 'nullable|exists:tweets,id',
            'location' => 'nullable|string|max:255',
            'device' => 'nullable|string|max:255',
            'audience' => 'nullable|in:public,circle',
            'reply_permission' => 'nullable|in:everyone,following,mentioned',
            'is_quote' => 'boolean',
            'quoted_tweet_id' => 'nullable|exists:tweets,id',
            'media' => 'nullable|array',
            'media.*.file_path' => 'required|string',
            'media.*.type' => 'required|string',
        ]);

        $tweet = request()->user()->tweets()->create([
            'content' => $data['content'],
            'parent_id' => $data['parent_id'] ?? null,
            'location' => $data['location'] ?? null,
            'device' => $data['device'] ?? null,
            'audience' => $data['audience'] ?? 'public',
            'reply_permission' => $data['reply_permission'] ?? 'everyone',
            'is_quote' => $data['is_quote'] ?? false,
            'quoted_tweet_id' => $data['quoted_tweet_id'] ?? null,
        ]);

        if (!empty($data['media'])) {
            foreach ($data['media'] as $i => $media) {
                $tweet->media()->create([
                    'file_path' => $media['file_path'],
                    'type' => $media['type'],
                    'order' => $i,
                ]);
            }
        }

        $this->extractHashtags($tweet);
        $this->extractMentions($tweet);

        return response()->json($tweet->load(['user', 'media']), 201);
    }

    public function show(Tweet $tweet)
    {
        $tweet->load([
            'user',
            'media',
            'likes',
            'retweets',
            'replies' => fn($q) => $q->with('user')->oldest(),
            'parent',
        ]);

        return $tweet;
    }

    public function like(Tweet $tweet)
    {
        request()->user()->tweetLikes()->firstOrCreate(['tweet_id' => $tweet->id]);

        return response()->json(['likes_count' => $tweet->likes()->count()]);
    }

    public function unlike(Tweet $tweet)
    {
        request()->user()->tweetLikes()->where('tweet_id', $tweet->id)->delete();

        return response()->json(['likes_count' => $tweet->likes()->count()]);
    }

    public function retweet(Tweet $tweet)
    {
        request()->user()->tweetRetweets()->firstOrCreate([
            'tweet_id' => $tweet->id,
            'type' => 'retweet',
        ]);

        return response()->json(['retweets_count' => $tweet->retweets()->count()]);
    }

    public function bookmark(Tweet $tweet)
    {
        request()->user()->tweetBookmarks()->firstOrCreate(['tweet_id' => $tweet->id]);

        return response()->json(['message' => 'Bookmarked']);
    }

    public function destroy(Tweet $tweet)
    {
        if ($tweet->user_id !== request()->user()->id) {
            abort(403);
        }

        $tweet->delete();

        return response()->noContent();
    }

    private function extractHashtags(Tweet $tweet): void
    {
        preg_match_all('/#(\w+)/', $tweet->content, $matches);

        foreach ($matches[1] as $tag) {
            $hashtag = \App\Models\Hashtag::firstOrCreate(['tag' => strtolower($tag)]);
            $tweet->hashtags()->syncWithoutDetaching($hashtag->id);
        }
    }

    private function extractMentions(Tweet $tweet): void
    {
        preg_match_all('/@(\w+)/', $tweet->content, $matches);

        foreach ($matches[1] as $username) {
            $user = \App\Models\User::where('username', $username)->first();
            if ($user) {
                $tweet->mentions()->firstOrCreate(['user_id' => $user->id]);
            }
        }
    }
}
