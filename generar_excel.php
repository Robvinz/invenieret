<?php
session_start();
$raiz = dirname(dirname(dirname(__file__)));
include('valotablapc.php'); 

function get_table_assoc($datos)
{
     $arreglo_assoc='';
    $i=0;	
    while($row = mysql_fetch_assoc($datos)){		
    $arreglo_assoc[$i] = $row;
    $i++;
    }
return $arreglo_assoc;
}


// function traerUltimoIdPartes($conexion){
            $sql = "select * from hardware 
                    where 1=1 and idSucursal = '".$_SESSION['idSucursal']."' 
                    order by id asc  ";
        //    echo $sql; 
        $consulta = mysql_query($sql,$conexion);
       $hardwars = get_table_assoc($consulta);
    //    echo '<pre>'; print_r($hardwars);  echo '</pre>';


header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename= archivo.xls");

?>


<table class="table">
                <thead>
                    <th>No Importacion</th>
                    <th>Lote</th>
                    <th>Serial</th>
                    <th>TipoProducto</th>
                    <th>Chasis</th>
                    <th>Modelo</th>
                    <th>Pulgadas</th>
                    <th>Procesador</th>
                    <th>Generacion</th>
                    <th>Ram</th>
                    <th>Disco</th>
                    <th>Marca</th>
                    <th>OC</th>
                    <th>Fecha OC</th>
                    <th>Cliente</th>
                    <th>Estado</th>
                    <th>Costo Item</th>
                    <th>Costo Importacion</th>
                    <th>Costo Producto</th>
                    <th>Precio Minimo Venta</th>
                    <th>Precio Real Venta</th>
                    <th>Ganancia Base</th>
                    <th>Ganancia</th>
                    <th>Wo</th>
                    <th>Retefuente</th>
                    <th>ReteIca</th>
                </thead>
                <tbody>

<?php
                
                
              foreach($hardwars as $hardward)
              {
                    // echo '<br>'.$hardward['serial']; 
                $sql = "select * from estadosInicioPedido where id= '".$hardward['idEstadoInventario']."'";
                $consulta = mysql_query($sql,$conexion);
                $infoEstado = mysql_fetch_assoc($consulta); 

                $sql = "select * from subtipoParte where id = '".$hardward['idSubInv']."'  ";
                $consulta = mysql_query($sql,$conexion);
                $infoSubtipo = mysql_fetch_assoc($consulta); 

                $sql = "select * from marcas where id = '".$hardward['idMarca']."' ";
                $consulta = mysql_query($sql,$conexion);
                $infoMarca = mysql_fetch_assoc($consulta); 
                
                $sql = "select p.idPedido  as pedido , a.precioVenta as precioVenta
                from asociadoItemInicioPedidoHardwareOparte  a
                inner join  itemsInicioPedido i on (i.id = a.idItemInicioPedido)
                inner join pedidos p on (p.idPedido = i.idPedido)
                where a.id = '".$hardward['idAsociacionItem']."'  "; 
                $consulta = mysql_query($sql,$conexion);
                $numeroPedido = mysql_fetch_assoc($consulta); 
     
                $sql = "select * from pedidos where idPedido = '".$numeroPedido['pedido']."'   "; 
                $consulta = mysql_query($sql,$conexion);
                $infoPedido = mysql_fetch_assoc($consulta); 

                // if($numeroPedido['serial']=='2v241z2'){
                //     echo '<pre>pedido123456'; print_r($infoPedido);  echo '</pre>';die();
                    
                // }

                $sql = "select * from asociadoItemInicioPedidoHardwareOparte where id= '".$hardward['idAsociacionItem']."'  ";
                $consulta = mysql_query($sql,$conexion);
                $infoAsociadoItemInicio = mysql_fetch_assoc($consulta);
                

                $sql = "select c.nombre from pedidos p
                inner join cliente0 c on (c.idcliente = p.idCliente)
                where idPedido = '".$numeroPedido['pedido']."'";
                $consulta = mysql_query($sql,$conexion);
                $nombreCliente = get_table_assoc($consulta);
                    //  echo '<pre>'; print_r($nombreCliente);  echo '</pre>';



                $gananBase = $hardward['precioMinimoVenta'] - $hardward['costoProducto'];
                $ganancia = $numeroPedido['precioVenta'] -  $hardward['costoProducto'] ;
                
                $estado =  $hardward['idEstadoInventario'];
                $retefuente=0;
                $reteica = 0;
                
                if($infoPedido['wo']==1)
                {  
                    $wo='SI';
                    $retefuente = ($infoPedido ['porcenretefuente'] * $numeroPedido['precioVenta'])/100;
                    $reteica = ($infoPedido ['porcenreteica'] * $numeroPedido['precioVenta'])/100;
                } 
                else{
                    $wo='NO';
                }

                $sql = "select * from subtipoParte where id = '".$hardward['idRam1']."'  ";
                $consulta = mysql_query($sql,$conexion);
                $subTipoParte = get_table_assoc($consulta);
                $infoRam1 = $subTipoParte;

                $sql = "select * from subtipoParte where id = '".$hardward['idRam2']."'  ";
                $consulta = mysql_query($sql,$conexion);
                $subTipoParte = get_table_assoc($consulta);
                $infoRam2 = $subTipoParte;

                $sql = "select * from subtipoParte where id = '".$hardward['idRam3']."'  ";
                $consulta = mysql_query($sql,$conexion);
                $subTipoParte = get_table_assoc($consulta);
                $infoRam3 = $subTipoParte;
                
                $sql = "select * from subtipoParte where id = '".$hardward['idRam4']."'  ";
                $consulta = mysql_query($sql,$conexion);
                $subTipoParte = get_table_assoc($consulta);
                $infoRam4 = $subTipoParte;
                
                $valoresRam = $infoRam1[0]['descripcion'].'-'.$infoRam2[0]['descripcion'].'-'.$infoRam3[0]['descripcion'].'-'.$infoRam4[0]['descripcion'];
                
                $sql = "select * from subtipoParte where id = '".$hardward['idDisco1']."'  ";
                $consulta = mysql_query($sql,$conexion);
                $subTipoParte = get_table_assoc($consulta);
                $infoDisco1 = $subTipoParte;

                $sql = "select * from subtipoParte where id = '".$hardward['2']."'  ";
                $consulta = mysql_query($sql,$conexion);
                $subTipoParte = get_table_assoc($consulta);
                $infoDisco2 = $subTipoParte;

                $valoresDiscos = $infoDisco1[0]['descripcion'].'-'.$infoDisco2[0]['descripcion'];
                // // echo '<pre>'; print_r($hardward['chasis']);  echo '</pre>';
                
                echo '<tr>'; 
                echo '<td>'.$hardward['idImportacion'].'</td>';
                echo '<td>'.$hardward['lote'].'</td>';
                echo '<td>'.$hardward['serial'].'</td>';
                echo '<td>'.$infoSubtipo['descripcion'].'</td>';
                echo '<td>'.$hardward['chasis'].'</td>';
                echo '<td>'.$hardward['modelo'].'</td>';
                echo '<td>'.$hardward['pulgadas'].'</td>';
                echo '<td>'.$hardward['procesador'].'</td>';
                echo '<td>'.$hardward['generacion'].'</td>';
                echo '<td>'.$valoresRam.'</td>';
                echo '<td>'.$valoresDiscos.'</td>';
                echo '<td>'.$infoMarca['marca'].'</td>';
                echo '<td>'.$numeroPedido['pedido'] .'</td>';
                echo '<td>'.$infoPedido['fecha'].'</td>';
                echo '<td>'.$nombreCliente[0]['nombre'] .'</td>';
                echo '<td>'.$infoEstado['descripcion'].'</td>';

                
                echo '<td align="right">'.$hardward['costoItem'].'</td>';
                echo '<td align="right">'.$hardward['costoImportacion'].'</td>';
                echo '<td align="right">'.$hardward['costoProducto'].'</td>';
                echo '<td align="right">'.$hardward['precioMinimoVenta'].'</td>';
                echo '<td align="right">'.$infoAsociadoItemInicio['precioVenta'].'</td>';
                
                echo '<td align="right">'.$gananBase.'</td>';
                echo '<td align="right">'.$ganancia.'</td>';
                echo '<td>'.$wo.'</td>';
                echo '<td align="right">'.$retefuente.'</td>';
                echo '<td align="right">'.$reteica.'</td>';
                
                echo '</tr>';
                
            }




?>
     </tbody>
     </table> 




















     