@php
    $crumbs = [
        ['name' => 'Trang chủ', 'route' => route('articles.index')],
    ];
    if (request()->routeIs('articles.create')) {
        $crumbs[] = ['name' => 'Tạo bài viết'];
    } elseif (request()->routeIs('articles.edit')) {
        $crumbs[] = ['name' => 'Sửa bài viết'];
    } elseif (request()->routeIs('articles.show')) {
        $crumbs[] = ['name' => 'Chi tiết bài viết'];
    }
@endphp
<nav style="margin-bottom:12px">
    @foreach($crumbs as $i => $c)
        @if(isset($c['route']))
            <a href="{{ $c['route'] }}">{{ $c['name'] }}</a>
        @else
            <span>{{ $c['name'] }}</span>
        @endif
        @if($i < count($crumbs)-1)
            &raquo;
        @endif
    @endforeach
</nav>
