<?php
include "conex.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Registro</title>
    <link rel="stylesheet" href="estilos.css">
    <!-- Aqui tenim 2 scripts per els titols per si agafen l'opció d'altre titol que aparegui un recuadre per a poder escriure l'altre titol -->
    <script>
      function addCleseTitulo1(){

         let valor = document.getElementById('Titulo1').value; 

         console.log(valor);

         if(valor == 'Otro'){ 

         document.getElementById('OtroTitulo1').style.display = 'block'; 

         }

         else{

         document.getElementById('OtroTitulo1').style.display = 'none';

         }

         }
    </script>
    <script>
      function addCleseTitulo2(){

      let valor = document.getElementById('Titulo2').value; 

      console.log(valor);

      if(valor == 'Otro'){ 

      document.getElementById('OtroTitulo2').style.display = 'block'; 

      }

      else{

      document.getElementById('OtroTitulo2').style.display = 'none';

      }

      }
    </script>
    <!--Funcio per validar el dni per a veure que estigui correcte -->
    <script>
      function validar(value){

         var validChars = 'TRWAGMYFPDXBNJZSQVHLCKET';
         var nifRexp = /^[0-9]{8}[TRWAGMYFPDXBNJZSQVHLCKET]$/i;
         var nieRexp = /^[XYZ][0-9]{7}[TRWAGMYFPDXBNJZSQVHLCKET]$/i;
         var str = value.toString().toUpperCase();

         if (!nifRexp.test(str) && !nieRexp.test(str)) return alert("EL DNI/NIE no es correcte");

         var nie = str
            .replace(/^[X]/, '0')
            .replace(/^[Y]/, '1')
            .replace(/^[Z]/, '2');

         var letter = str.substr(-1);
         var charIndex = parseInt(nie.substr(0, 8)) % 23;

         if (validChars.charAt(charIndex) === letter) return true;
         
         return alert("EL DNI/NIE no es correcte");
         }
    </script>
</head>
<body>
    <div class="container">
        <div class="text">
           Alta de Professor
        </div>
        <!-- Aqui tenim un missatge d'error que ens dira si el dni introduit ja es o no a la base de dades-->
        <div class="error-message">
            <?php
            if (isset($error_message)) {
                echo '<p>' . $error_message . '</p>';
            }
            ?>
        </div>
        <form action="prova3.php" method="post" enctype="multipart/form-data">
           <div class="form-row">
              <div class="input-data">
                 <input type="text" id="codigo_validacion" name="codigo_validacion" required>
                 <div class="underline"></div>
                 <label for="">Codi de Validació</label>
              </div>
              <div class="input-data">
                 <input type="text" id="dni" name="dni" required onblur="validar(this.value)">
                 <div class="underline"></div>
                 <label for="DNI">DNI</label>
              </div>
           </div>
           <div class="form-row">
              <div class="input-data">
                 <input type="text" readonly>
                 <div class="underline"></div>
                 <label for="">Nom</label>
              </div>
              <div class="input-data">
                 <input type="text" readonly>
                 <div class="underline"></div>
                 <label for="">1er Cognom</label>
              </div>
           </div>
           <div class="form-row">
              <div class="input-data">
                 <input type="text" readonly>
                 <div class="underline"></div>
                 <label for="">2on Cognom (Opcional)</label>
              </div>
              <div class="input-data">
                 <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required>
                 <div class="underline"></div>
              </div>
           </div>
           <div class="form-row">
              <div class="input-data">
                 <input type="file" accept=".jpg, .jpeg, .png" value=""id="foto" name="foto" required>
                 <div class="underline"></div>
              </div>
              <div class="input-data">
                 <input type="email" readonly>
                 <div class="underline"></div>
                 <label for="">Email</label>
              </div>
           </div>
           <div class="form-row">
              <div class="input-data">
                 <input type="tel" readonly>
                 <div class="underline"></div>
                 <label for="">Telèfon</label>
              </div>
           </div>
            <div class="text">
               Dades acadèmiques
            </div>
           <div class="form-row">
              <div class="input-data">
                 Titol1 
              </div>
           </div>
           <div class="form-row">
              <div class="input-data" id="estudi1" name="estudi1">
                 <select required id="estudi1" name="estudi1">
                    <option value="" disabled selected>Seleccioni Tipus d'Estudi</option>
                    <option value="Postgrau">Postgrau</option>
                    <option value="Llicenciatura">Llicenciatura</option>
                    <option value="Grau">Grau</option>
                 </select>
              </div>
              <div class="input-data" id="titulo1" name="titulo1">
                 <select id="Titulo1" name="titulo1" required onchange="addCleseTitulo1()">
                    <option value="" disabled selected>Nom d'Estudis</option>
                    <?php
                    // Per a la seleccio d'estudis fem un select de la base de dades i que ens demostri els estudis que hi han com s'ha demanat al projecte
                    $query = "SELECT * FROM titulos";
                    $result = mysqli_query($conn, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<option value=" . $row['nombre'] . ">" . $row['nombre'] . "</option>";
                    }
                    ?>
                    <option value="Otro">Introdueix un altre</option>
                 </select>
              </div>
              <div class="input-data" id="OtroTitulo1" name="OtroTitulo1" style="display: none;">
               <input type="text" id="OtroTitulo1" name="OtroTitulo1" placeholder="Nom d'Estudis">
              </div>
           </div>
           <div class="form-row">
            <div class="input-data">
               Titol2
            </div>
         </div>
         <div class="form-row">
            <div class="input-data" id="estudi2" name="estudi2">
               <select required id="estudi2" name="estudi2">
                  <option value="" disabled selected>Seleccioni Tipus d'Estudi</option>
                  <option value="Postgrau">Postgrau</option>
                  <option value="Llicenciatura">Llicenciatura</option>
                  <option value="Grau">Grau</option>
               </select>
            </div>
            <div class="input-data" id="titulo2" name="titulo2">
               <select id="Titulo2" name="titulo2" required onchange="addCleseTitulo2()">
                  <option value="" disabled selected>Nom d'Estudis</option>
                    <?php
                    //El mateix aqui que avanç
                    mysqli_data_seek($result, 0);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<option value='" . $row['nombre'] . "'>" . $row['nombre'] . "</option>";
                    }
                    ?>
                    <option value="Otro">Introdueix un altre</option>
               </select>
            </div>
            <div class="input-data" id="OtroTitulo2" name="OtroTitulo2" style="display: none;">
               <input type="text" id="OtroTitulo2" name="OtroTitulo2" placeholder="Nombre de los estudios">
            </div>
         </div>
           <div class="form-row submit-btn">
              <div class="input-data">
                 <div class="inner"></div>
                 <input type="submit" value="Enviar">
              </div>
           </div>
        </form>
    </div>
</body>
</html>
