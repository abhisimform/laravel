<?php

use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/pagination', function () {
    // DB::table('users')->simplePaginate(2)->dump();
    $users = User::paginate(5);
    $users->currentPage();
    $users->total();
    $users->lastPage();
    $users->perPage();
    $users->count();
    $users->firstItem();
    $users->lastItem();
    $users->hasMorePages();
    $users->nextPageUrl();
    $users->previousPageUrl();
    $users->url(50);
    $users->getUrlRange(1, 10);
    $users->items();
    $users->getCollection();
    dump(get_class($users));

    $users = User::simplePaginate(5);
    $users->currentPage();
    $users->perPage();
    $users->count();
    $users->items();
    $users->hasMorePages();
    $users->nextPageUrl();
    $users->previousPageUrl();
    dump(get_class($users));

    $users = User::select('id', 'name')->orderBy('id')->cursorPaginate(5);
    $users->cursor();
    $users->hasMorePages();
    $users->nextCursor();
    $users->previousCursor();
    $users->nextPageUrl();
    $users->previousPageUrl();
    $users->items();
    $users->count();
    dump(get_class($users), $users);
});

Route::get('/pagination-test1', function () {
    $page = Event::orderBy('id')
        ->paginate(20);
    return response()->json($page, 200, [], JSON_PRETTY_PRINT);
});

Route::get('/scan', function () {

    $seen = [];
    $cursor = null;

    do {
        $page = Event::orderBy('id')
            ->cursorPaginate(
                100,
                ['*'],
                'cursor',
                $cursor
            );

        foreach ($page as $row) {

            $seen[] = $row->counter;
        }
        $cursor = $page->nextCursor();
    } while ($cursor);

    return [
        'total_found' => count($seen),
        'unique_found' => count(array_unique($seen))
    ];
});
//  ----------------------------------------------------------------------
// | Test                                | Expected Result                |
// | ----------------------------------- | ------------------------------ |
// | UUIDv4 + orderBy(id)                | Stable, not insertion order    |
// | UUIDv4 + orderBy(created_at)        | Broken / unsafe                |
// | UUIDv4 + orderBy(created_at,id)     | Stable                         |
// | UUIDv7 + orderBy(id)                | Stable + roughly chronological |
// | UUIDv7 + orderBy(created_at,id)     | Stable                         |
// | VARCHAR random IDs + orderBy(id)    | Stable alphabetical order      |
// | BIGINT auto increment + orderBy(id) | Exact insertion order          |
