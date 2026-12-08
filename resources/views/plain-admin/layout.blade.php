<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="csrf-token" content="{!! csrf_token() !!}" />
    <meta name="description" content="Jaxon DbAdmin">
    <meta name="author" content="Thierry Feuzeu">
    <title>Jaxon DbAdmin &mdash; @yield('pageTitle')</title>

    @include('layout.header')

    <link rel="stylesheet" href="/plain-admin/bootstrap.min.css" />
    <link rel="stylesheet" href="/plain-admin/main.css" />
    <style>
      html {
        font-size: 14px;
      }
      #bootstrap5Modal .modal-dialog {
        max-width: 700px;
      }
    </style>
  </head>
  <body>
      <div style="padding-top: 5px;">
        <main>
          @yield('content')
        </main>
      </div>

      @include('layout.footer')
  </body>
</html>
