@extends('plain-admin.layout')

@section('pageTitle', __('Audit'))

@section('htmlHeader')
  @jxnCss
@endsection

@section('htmlFooter')
  @jxnJs

  @jxnScript
<script type='text/javascript'>
  @jxnPackage($package, 'ready');
</script>
@endsection

@section('content')
        <div class="container-fluid px-3">
          {!! $di->g($ui)->layout() !!}
        </div>
@endsection
