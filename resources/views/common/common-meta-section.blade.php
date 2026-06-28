
<meta charset="UTF-8" />
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0" />

@php
$route = request()->route()->getName();

$seo = config("seo.$route") ?? config('seo.default');
@endphp

<title>{{ $seo['title'] }}</title>
<meta name="description" content="{{ $seo['description'] }}">
<meta name="keywords" content="{{ $seo['keywords'] }}">
<meta property="og:title" content="{{ $seo['og_title'] }}">
<meta property="og:description" content="{{ $seo['og_description'] }}">
<meta property="og:image" content="{{ asset('images/'.$seo['og_image']) }}">
<meta name="author" content="Gagan" />
<meta name="copyright" content="{{ url('/') }}" />
<link rel="canonical" href="{{ url()->current() }}" />
