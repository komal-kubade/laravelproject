<div class="post-container" id="post-{{ $post->id }}">
    <div class="flex items-start space-x-3">
        <div class="user-avatar text-sm flex-shrink-0">{{ strtoupper(substr($post->user ? $post->user->name : 'G', 0, 1)) }}</div>
        <div class="flex-1">
            <div class="flex items-center space-x-2 mb-2">
                <span class="font-semibold text-gray-800">{{ $post->user ? $post->user->name : 'Guest' }}</span>
                <span class="text-gray-400">•</span>
                <span class="text-sm text-gray-500">{{ $post->created_at->diffForHumans() }}</span>
            </div>
            <div class="text-gray-700 leading-relaxed">{!! nl2br(e($post->content)) !!}</div>

            <div class="mt-4 flex flex-wrap items-center gap-3">
                {{-- Likes --}}
                <div class="flex items-center space-x-2">
                    @auth
                        @if($post->likedBy(auth()->user()))
                            <form method="POST" action="{{ route('posts.unlike', $post->id) }}" class="inline">
                                @csrf
                                <button type="submit" class="like-btn flex items-center space-x-1 text-red-500 hover:text-red-600 font-medium">
                                    <span>❤️</span>
                                    <span>{{ $post->likes()->count() }}</span>
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('posts.like', $post->id) }}" class="inline">
                                @csrf
                                <button type="submit" class="like-btn flex items-center space-x-1 text-gray-500 hover:text-red-500 font-medium">
                                    <span>🤍</span>
                                    <span>{{ $post->likes()->count() }}</span>
                                </button>
                            </form>
                        @endif
                    @else
                        <span class="flex items-center space-x-1 text-gray-400">
                            <span>🤍</span>
                            <span>{{ $post->likes()->count() }}</span>
                        </span>
                    @endauth
                </div>

                @auth
                    <button class="text-sm text-purple-600 hover:text-purple-700 font-medium js-reply-toggle" data-id="{{ $post->id }}">💬 Reply</button>
                    @if(auth()->id() === $post->user_id || (auth()->user() && auth()->user()->is_admin))
                        <form method="POST" action="{{ route('posts.destroy', $post->id) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-red-600 hover:text-red-700 font-medium">🗑️ Delete</button>
                        </form>
                    @endif
                    @if(auth()->user() && auth()->user()->is_admin && $post->user)
                        @if($post->user->is_blocked)
                            <form method="POST" action="{{ route('users.unblock', $post->user->id) }}" class="inline">
                                @csrf
                                <button type="submit" class="text-sm text-green-600 hover:text-green-700 font-medium">✅ Unblock</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('users.block', $post->user->id) }}" class="inline">
                                @csrf
                                <button type="submit" class="text-sm text-orange-600 hover:text-orange-700 font-medium">🚫 Block</button>
                            </form>
                        @endif
                    @endif
                @endauth

                <form method="POST" action="{{ route('posts.report', $post->id) }}" class="inline">
                    @csrf
                    <button type="submit" class="text-sm text-yellow-600 hover:text-yellow-700 font-medium">⚠️ Report</button>
                </form>
                <a href="{{ route('posts.thread', $post->id) }}" class="text-sm text-gray-500 hover:text-gray-700 font-medium">🔗 View thread</a>
            </div>

            @auth
                <form class="js-reply-form hidden mt-4" id="reply-form-{{ $post->id }}" method="POST" action="{{ route('posts.store') }}">
                    @csrf
                    <input type="hidden" name="topic_id" value="{{ $post->topic_id }}">
                    <input type="hidden" name="parent_id" value="{{ $post->id }}">
                    <textarea name="content" rows="3" placeholder="Write your reply..." required></textarea>
                    <div class="mt-2 flex space-x-2">
                        <button type="submit" class="btn-primary">Post Reply</button>
                        <button type="button" class="btn-secondary js-reply-cancel">Cancel</button>
                    </div>
                </form>
            @endauth
        </div>
    </div>

    @if($post->children->count())
        <div class="reply-thread" id="replies-{{ $post->id }}">
            @foreach($post->children as $child)
                @include('topics._post', ['post' => $child, 'depth' => $depth + 1])
            @endforeach
            @if(method_exists($post->children, 'hasMorePages'))
                @php
                    $children = $post->children;
                @endphp
                @if($children->hasMorePages())
                    @php
                        $next = $children->currentPage() + 1;
                        $params = request()->query();
                        $params['replies_page_' . $post->id] = $next;
                        $remaining = $children->total() - ($children->perPage() * $children->currentPage());
                        if ($remaining < 0) $remaining = 0;
                        $url = route('topics.show', $post->topic_id) . '?' . http_build_query($params);
                    @endphp
                    <div class="mt-3">
                        <a href="{{ $url }}" class="text-sm text-purple-600 hover:text-purple-700 font-medium">📥 Load more replies ({{ $remaining }} more)</a>
                    </div>
                @elseif($children->total() > $children->count())
                    <div class="mt-3 text-sm text-gray-500">Showing {{ $children->count() }} of {{ $children->total() }} replies</div>
                @endif
            @endif
        </div>
    @else
        <div class="reply-thread" id="replies-{{ $post->id }}"></div>
    @endif
</div>
