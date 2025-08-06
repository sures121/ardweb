@extends('layouts.dashboard')
@section('content')

<h1 class="h3 mb-3">
    Create Menu
</h1>
<ul class="dd-list">
<?php
\App\Models\Menu::loadAdminMenu($menu);
?>
</ul>
@endsection