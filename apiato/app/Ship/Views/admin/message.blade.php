@extends('ship::layouts.admin')
@section('content')
<a class="back-link" href="/admin/messages">Back to messages</a><section id="message-detail" data-record-id="{{ $recordId }}"><p class="loading-state">Loading message…</p></section>
@endsection
