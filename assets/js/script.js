$(document).ready(function(){
    $("#formContato").submit(function(e){
     e.preventDefault();

     let formData = new FormData(this);

     $.ajax({  
          url: "assets/php/add_contato.php",
          type: "POST",
          data: formData,
          processData: false,
          contentType: false,
          success(response){
            alert(response);
          $("#formContato")[0].reset();
          },
          error(xhr, status, error){
               alert("Ocorreu um erro: " + xhr.responseText);
          },
     });
    });

$("#formContatoEdit").submit(function(e){
     e.preventDefault();

     let formData = new FormData(this);

     $.ajax({  
          url: "assets/php/edita_contato.php",
          type: "POST",
          data: formData,
          processData: false,
          contentType: false,
          success(response){
            alert(response);
           $("#formContatoEdit")[0].reset();
           window.location.href = 'contato.php?view=1';
          },
          error(xhr, status, error){
               alert("Ocorreu um erro: " + xhr.responseText);
          },
     });
    });

});

