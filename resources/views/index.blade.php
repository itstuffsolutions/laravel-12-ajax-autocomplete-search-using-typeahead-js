<!DOCTYPE html>
<html>
<head>
    <title>Laravel 12 Ajax Autocomplete Search using Typeahead JS - ItStuffSolutiotions.io</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
      
  <div class="container">
    <div class="card mt-5 shadow-sm">
      <h3 class="card-header p-3 text-center">
        Laravel 12 Ajax Autocomplete Search using Typeahead JS - ItStuffSolutiotions.io
      </h3>

      <div class="card-body d-flex justify-content-center p-5">
        <div class="col-12 col-md-4">
          <input type="text" class="form-control typeahead" id="search" placeholder="Search here...">
        </div>
      </div>
    </div>
  </div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.1/bootstrap3-typeahead.min.js"></script>

<script type="text/javascript">

    var URL = "{{ route('search') }}";


    $('#search').typeahead({
            source: function (search_text, process) {

                return $.get(URL, { query: search_text }, function (data) {

                    return process(data);

                });

            }

        });

  

</script>


      
</body>
</html>