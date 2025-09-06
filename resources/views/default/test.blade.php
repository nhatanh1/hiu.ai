@extends('panel.layout.app', ['disable_tblr' => true, 'disable_titlebar' => true])
@section('title', __('Overview'))

@section('content')
    <script
        defer
        src="https://magicai.test/vendor/chatbot/js/external-chatbot.js"
        data-chatbot-uuid="d23a0f73-60a7-4107-8345-59dbc728dd87"
        data-iframe-width="420"
        data-iframe-height="745"
        data-language="en"
    ></script>
@endsection
