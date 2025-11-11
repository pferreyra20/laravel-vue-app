<template>
    <main class="c-main" style="background-image: url('assets/img/Fondo_Formularios.jpg');">
        <!-- Breadcrumb -->
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/"><b>Home</b></a></li>
            <li class="breadcrumb-item"><b>Abonos</b></li>
        </ol>
        <!-- GRILLA Y BUSCADOR -->
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <button type="button" @click="abrirModal('insert')" class="btn btn-info" title="Nuevo regristro">
                        <i class="cil-plus"></i>&nbsp;Nuevo
                    </button>
                    <button type="button" @click="abrirModal('copia')" class="btn btn-primary" title="Copia Abonos">
                        <i class="cil-copy"></i>&nbsp;Copia
                    </button>
                </div>
                <div class="card-body">
                    <div class="form-group row">
                        <div class="col-md-6">
                            <div class="input-group">
                                <input type="text" v-model="busqueda" @keyup.enter="listarCampos(1, busqueda)" class="form-control" placeholder="Texto a buscar">
                                <button type="submit" @click="listarCampos(1, busqueda)" class="btn btn-info" title="Busca regristro"><i class="cil-search"></i> Buscar</button>
                            </div>
                        </div>
                    </div>
                    <table class="table table-responsive-lg table-striped table-lg">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Numero</th>
                                <th>Paciente</th>
                                <th>Costo</th>
                                <th>Opciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="abonos in arrayCampos" :key="abonos.id">
                            	<td v-text="abonos.fecha"></td>
                                <td v-text="abonos.numero"></td>
                                <td v-text="abonos.paciente"></td>
                                <td v-text="abonos.total"></td>
                                <td>
                                    <button type="button" @click="abrirModal('consulta',abonos)" class="btn btn-success btn-md" title="Consulta/Edita registro">
                                        <i class="cil-pencil"></i>
                                    </button> 
                                   <button type="button" class="btn btn-danger btn-md" @click="deleteCampos(abonos.id, abonos.numero)" title="Elimina registro">
                                        <i class="cil-trash"></i>
                                    </button> 
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <nav>
                        <ul class="pagination">
                            <li class="page-item" v-if="pagination.current_page > 1">
                                <a class="page-link" href="#" @click.prevent="cambiarPagina(pagination.current_page - 1, busqueda)">Ant</a>
                            </li>
                            <li class="page-item" v-for="page in pagesNumber" :key="page" :class="[page == isActived ? 'active' : '']">
                                <a class="page-link" href="#" @click.prevent="cambiarPagina(page, busqueda)" v-text="page"></a>
                            </li>
                            <li class="page-item" v-if="pagination.current_page < pagination.last_page">
                                <a class="page-link" href="#" @click.prevent="cambiarPagina(pagination.current_page + 1, busqueda)">Sig</a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>

        <!--MODAL DE INSERT-->
        <div class="modal fade" tabindex="-1" :class="{'mostrar' : modal==1}" role="dialog" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true" id="modalInsertAbono">
            <div class="modal-dialog" role="document" style="max-width: 95%; top: 25px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" v-text="tituloModal"></h4>
                        <button type="button" class="close" @click="cerrarModal('pacientes')" aria-label="Close" style="color: rgb(255, 255, 255);">
                            <span aria-hidden="true"><i class="cil-x"></i></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div v-show="error" class="alert alert-danger">
                            <ul>
                                <div v-for="error in errors" :key="error" v-text="error"></div>
                            </ul>
                        </div>
                        <form action="" method="post" enctype="multipart/form-data" class="form-horizontal" name="formLineasAbonos">
                            <fieldset class="border p-1">
                                <legend class="w-auto" style="color: blue;"><strong>Datos Iniciales</strong></legend>
                                <div class="form-group row">
                                    <label class="col-md-1 form-control-label">&nbsp;&nbsp;Fecha</label>
                                    <div class="col-md-2">
                                        <date-picker 
                                            input-class="form-control" 
                                            v-model="fecha" 
                                            valueType = "format"
                                            :formatter="momentFormat">
                                        </date-picker>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-1 form-control-label" for="text-input">&nbsp;&nbsp;Numero</label>
                                    <div class="col-md-2">
                                        <input type="number" v-model="numero" class="form-control" readonly>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-1 form-control-label">&nbsp;&nbsp;Paciente</label>
                                    <div class="col-md-9">
                                        <v-select
                                            :components = "{OpenIndicator, Deselect}"
                                            @search = "selectPacientes"
                                            label = "paciente"
                                            :options = "arrayPacientes"
                                            :filterable = "false"
                                            placeholder = "Buscar Paciente"
                                            @input = "getDatosPaciente"
                                            :autoscroll = "true"
                                            v-model="paciente"> 
                                            <div slot="no-options">Lo sentimos, no hay opciones de coincidencia.</div>
                                        </v-select>
                                    </div>
                                </div>
                                <template v-if="id_paciente > 0">
                                    <div class="form-group row">
                                        <label class="col-md-1 form-control-label">&nbsp;&nbsp;Cond. IVA</label>
                                        <div class="col-md-4">
                                            <select class="form-control" v-model="id_condicion_iva_empresa" disabled>
                                                <option v-for="condicion_iva in arrayCondicionIVA" :key="condicion_iva.id" :value="condicion_iva.id" v-text="condicion_iva.descripcion"></option>
                                            </select>
                                        </div>
                                        <template v-if="id_condicion_iva_empresa != id_condicion_iva_cf">
                                            <div class="col-md-1"></div>
                                            <label class="col-md-1 form-control-label">CUIT</label>
                                            <div class="col-md-3">
                                                <input type="text" v-model="cuit" class="form-control" readonly>
                                            </div>	
                                        </template>
                                    </div>
                                </template>
                                <template v-if="paciente_suma != '' || arrayPacientesACargo.length > 0">
                                    <hr>
                                    <template v-if="paciente_suma != ''">
                                        <div class="form-group row">
                                            <label class="col-md-1 form-control-label" style="color: red;">Paciente responsable</label>
                                            <div class="col-md-8">
                                                <input type="text" v-model="paciente_suma" class="form-control" style="color: red;" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row" >
                                            <div class="col-md-1"></div>
                                            <div class="col-md-11" style="color: red;">ATENCION: El paciente posee una persona responsable. Si desea cargar un abono para que lo use el grupo familiar, debe cargar como paciente a la persona responsable. </div>
                                        </div>
                                    </template>
                                    <template v-else>
                                        <div class="form-group row" >
                                            <div class="col-md-2">&nbsp;&nbsp;Pacientes a cargo</div>
                                            <div class="col-md-8">
                                                <table class="table table-responsive-sm table-bordered table-sm">
                                                    <thead>
                                                        <tr>
                                                            <th>DNI</th>
                                                            <th>Paciente</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="APacientesACargo in arrayPacientesACargo" :key="APacientesACargo.id">
                                                            <td v-text="APacientesACargo.dni"></td>
                                                            <td v-text="APacientesACargo.apellido_nombre"></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="form-group row" >
                                            <div class="col-md-2"></div>
                                            <div class="col-md-10" style="color: red;">Los pacientes a cargo podrán usar el abono cargado sin ningún tipo de restricción.</div>
                                        </div>
                                    </template>
                                </template>
                            </fieldset>
                            <br>
                            <template v-if="id_paciente > 0">
                                <fieldset class="border p-1">
                                    <br>
                                    <div class="form-group row">
                                        <label class="col-md-1 form-control-label" for="input">&nbsp;&nbsp;Especialidad</label>
                                        <div class="col-md-3">
                                            <select class="form-control" id="selectIdEspecialidad" v-model="id_especialidad_linea" v-on:change="selectMedicos(1)">
                                                <option value="0">GENERAL</option>
                                                <option v-for="especialidades in arrayEspecialidades" :key="especialidades.id" :value="especialidades.id" v-text="especialidades.descripcion"></option>
                                            </select>
                                        </div>
                                        <div class="col-md-1"></div>
                                        <label class="col-md-1 form-control-label" for="input">Profesional</label>
                                        <div class="col-md-3">
                                            <select class="form-control" id="selectIdMedico" v-model="id_medico_linea">
                                                <option value="0">GENERAL</option>
                                                <option v-for="medicos in arrayMedicos" :key="medicos.id" :value="medicos.id" v-text="medicos.medico"></option>
                                            </select>
                                        </div>
                                    </div>
                                </fieldset>
                                <br>
                                <fieldset class="border p-1">
									<legend class="w-auto" style="color: blue;"><strong>Prestaciones</strong></legend>
                                    <div class="form-group row">
                                        <label class="col-md-1 form-control-label" for="text-input">&nbsp;&nbsp;Obra Social</label>
                                        <div class="col-md-4">
                                            <select class="form-control" id="selectIdOSocial" v-model="id_obra_social_linea" v-on:change="cambiaObraSocial()">
                                                <option value="0" disabled>Seleccione Obra Social</option>
                                                <option v-for="obrasocial in arrayObraSocial" :key="obrasocial.id" :value="obrasocial.id" v-text="obrasocial.descripcion"></option>
                                            </select>
                                        </div>
                                    </div>
                                    <template v-if="id_obra_social_linea != id_obra_social_particular">
                                        <div class="form-group row">
                                            <label class="col-md-1 form-control-label" >&nbsp;&nbsp;Nro. Afiliado</label>
                                            <div class="col-md-4">
                                                <input type="text" v-model="nro_afiliado_linea" class="form-control" placeholder="Nº de afiliado de la obra social" maxlength="50" >
                                            </div>

                                            <label class="col-md-1 form-control-label">Plan</label>
                                            <div class="col-md-4">
                                                <input type="text" v-model="nro_plan_linea" class="form-control" placeholder="Plan de la obra social" maxlength="50" >
                                            </div>
                                        </div>
                                    </template>
                                    <template v-if="informacion_detallada_abonos_lineas == 1 && id_obra_social_linea != id_obra_social_particular">
                                        <br>
                                        <fieldset class="border p-1">
                                            <legend class="w-auto" style="color: blue;"><strong>Detalle</strong></legend>
                                            <div class="form-group row">
                                                <label class="col-md-2 form-control-label">&nbsp;&nbsp;Orden Medica</label>
                                                <div class="col-md-1">
                                                    <select class="form-control" v-model="orden_medica_linea">
                                                        <option value="1">SI</option>
                                                        <option value="2">NO</option>
                                                    </select>
                                                </div>
                                                <template v-if="orden_medica_linea==1">
                                                    <label class="col-md-2 form-control-label">Fecha Orden Medica</label>
                                                    <div class="col-md-2">
                                                        <date-picker 
                                                            input-class="form-control" 
                                                            v-model="orden_medica_fecha_linea" 
                                                            valueType = "format"
                                                            :formatter="momentFormat">
                                                        </date-picker>
                                                    </div>
                                                </template>
                                            </div>
                                            <template v-if="orden_medica_linea==1">
                                                <hr>
                                                <div class="form-group row">
                                                    <label class="col-md-2 form-control-label">&nbsp;&nbsp;Autorizado O. S.</label>
                                                    <div class="col-md-1">
                                                        <select class="form-control" v-model="autorizado_linea">
                                                            <option value="1">SI</option>
                                                            <option value="2">NO</option>
                                                        </select>
                                                    </div>
                                                    <template  v-if="autorizado_linea==1">
                                                        <label class="col-md-2 form-control-label">Fecha Autorizacion O. S.</label>
                                                        <div class="col-md-2">
                                                            <date-picker 
                                                                input-class="form-control" 
                                                                v-model="autorizado_fecha_linea" 
                                                                valueType = "format"
                                                                :formatter="momentFormat">
                                                            </date-picker>
                                                        </div>
                                                        <label class="col-md-2 form-control-label" >Token Autorización O. S.</label>
                                                        <div class="col-md-2">
                                                            <input type="text" v-model="autorizado_token_linea" class="form-control" maxlength="100" >
                                                        </div>
                                                    </template>
                                                </div>
                                                <template v-if="autorizado_linea==1">
                                                    <div class="form-group row">
                                                        <label class="col-md-2 form-control-label">&nbsp;&nbsp;Sesiones Autorizado O. S.</label>
                                                        <div class="col-md-1">
                                                            <input type="number" class="form-control" v-model="autorizado_sesiones_linea" min="1" max="999">
                                                        </div>
                                                    </div>
                                                    <hr>
                                                    <div class="form-group row">
                                                        <label class="col-md-2 form-control-label">&nbsp;&nbsp;Tipo de facturación</label>
                                                        <div class="col-md-3">
                                                            <select class="form-control" v-model="tipo_facturacion_linea">
                                                                <option value="1">POR COLEGIO PROFESIONAL</option>
                                                                <option value="2">POR SISTEMA</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <template v-if="tipo_facturacion_linea == 1">
                                                        <hr>
                                                        <div class="form-group row">
                                                            <label class="col-md-2 form-control-label">&nbsp;&nbsp;Pagado</label>
                                                            <div class="col-md-1">
                                                                <select class="form-control" v-model="pago_linea">
                                                                    <option value="1">SI</option>
                                                                    <option value="2">NO</option>
                                                                </select>
                                                            </div>
                                                            <template  v-if="pago_linea==1">
                                                                <label class="col-md-2 form-control-label">Fecha Pago</label>
                                                                <div class="col-md-2">
                                                                    <date-picker 
                                                                        input-class="form-control" 
                                                                        v-model="pago_fecha_linea" 
                                                                        valueType = "format"
                                                                        :formatter="momentFormat">
                                                                    </date-picker>
                                                                </div>
                                                            </template>
                                                        </div>
                                                    </template>
                                                </template>
                                            </template>
                                        </fieldset>
                                        <br>
                                        <br>
                                    </template>
                                    <div class="form-group row">
                                        <label class="col-md-1 form-control-label" for="text-input">&nbsp;&nbsp;Prestaciones</label>
                                        <div class="col-md-4">
                                            <select class="form-control" v-model="id_prestacion_linea" id="selectIdPrestaciones" v-on:change="cambiaPrestaciones()">>
                                                <option value="0" disabled>Seleccione la prestacion</option>
                                                <option v-for="prestaciones in arrayPrestaciones" :key="prestaciones.id" :value="prestaciones.id" v-text="prestaciones.descripcion"></option>
                                            </select>
                                        </div>
                                        <template v-if="arrayPrestaciones.length > 0">
                                            <label class="col-md-1 form-control-label" for="text-input">Coseguro</label>
                                            <div class="col-md-2">
                                                <input type="number" class="form-control" v-model="coseguro_linea" placeholder="Cantidad" readonly>
                                            </div>
                                            <template v-if="descuentos_prestaciones == 1">
                                                <label class="col-md-1 form-control-label">Tipo Desc.</label>
                                                <div class="col-md-1">
                                                    <select class="form-control" v-model="tipo_descuento_linea" v-on:change="calculoLinea()">
                                                        <option value="1">PORC.</option>
                                                        <option value="2">IMPO.</option>
                                                    </select>
                                                </div>
                                                <label class="col-md-1 form-control-label" for="text-input" v-if="tipo_descuento_linea == 1">% Descuento</label>
                                                <label class="col-md-1 form-control-label" for="text-input" v-else>$ Descuento</label>
                                                <div class="col-md-1">
                                                    <input type="number" class="form-control" v-model="descuento_linea" placeholder="Porc" min="1" max="999" v-on:change="calculoLinea()" v-if="tipo_descuento_linea == 1">
                                                    <input type="number" class="form-control" v-model="descuento_linea" placeholder="Cant" min="1" max="99999" v-on:change="calculoLinea()" v-else>
                                                </div>
                                            </template>
                                        </template>
                                    </div>
                                    <template v-if="arrayPrestaciones.length > 0">
                                        <div class="form-group row">
                                            <label class="col-md-1 form-control-label" for="text-input">&nbsp;&nbsp;Cantidad</label>
                                            <div class="col-md-1">
                                                <input type="number" class="form-control" v-model="cantidad_linea" placeholder="Cantidad" min="1" max="999" v-on:change="calculoLinea()">
                                            </div>
                                            <label class="col-md-1 form-control-label" for="text-input">Total</label>
                                            <div class="col-md-2">
                                                <input type="number" class="form-control" v-model="total_linea" placeholder="Total" readonly >
                                            </div>
                                            <label class="col-md-1 form-control-label">Tipo Venc.</label>
                                            <div class="col-md-2">
                                                <select class="form-control" v-model="tipo_vencimiento_linea">
                                                    <option value="1">CANTIDAD</option>
                                                    <option value="2">FECHA VENCIMIENTO</option>
                                                    <option value="3">CANT. / FECHA VENC.</option>
                                                </select>
                                            </div>
                                            <div class="col-md-2" v-if="tipo_vencimiento_linea != 1">
                                                <date-picker 
                                                    input-class="form-control" 
                                                    v-model="fecha_vencimiento_linea" 
                                                    valueType = "format"
                                                    :formatter="momentFormat">
                                                </date-picker>
                                            </div>
                                            <div class="col-md-1">
                                                <button type="button" @click="getLineas()" class="btn btn-success" title="Agrega prestación">
                                                    <i class="cil-plus" ></i>
                                                </button>
                                            </div>
                                        </div>
                                    </template>
                                    <template v-if="arrayAbonosLineas.length > 0">
                                        <hr>
                                        <table class="table table-responsive-sm table-striped table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Especialidad</th>
                                                    <th>Profesional</th>
                                                    <th>Obra Social</th>
                                                    <th>Prestacion</th>
                                                    <th v-if="informacion_detallada_abonos_lineas == 1">O. M.</th>
                                                    <th v-if="informacion_detallada_abonos_lineas == 1">F. O. M.</th>
                                                    <th v-if="informacion_detallada_abonos_lineas == 1">Autorizado</th>
                                                    <th v-if="informacion_detallada_abonos_lineas == 1">F. Autorizado</th>
                                                    <th v-if="informacion_detallada_abonos_lineas == 1">T. Facturacion</th>
                                                    <th v-if="informacion_detallada_abonos_lineas == 1">Pagado</th>
                                                    <th v-if="informacion_detallada_abonos_lineas == 1">F. Pagado</th>
                                                    <th>Tipo Venc.</th>
                                                    <th>Cantidad</th>
                                                    <th>Fecha Venc</th>
                                                    <th>Coseguro</th>
                                                    <th v-if="descuentos_prestaciones == 1">T. Desc.</th>
                                                    <th v-if="descuentos_prestaciones == 1">Desc.</th>
                                                    <th>Total</th>
                                                    <th>Opciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(AbonosLineas,index) in arrayAbonosLineas" :key="AbonosLineas.id">
                                                    <td v-text="AbonosLineas.especialidad"></td>
                                                    <td v-text="AbonosLineas.medico"></td>
                                                    <td v-text="AbonosLineas.obra_social"></td>
                                                    <td v-text="AbonosLineas.obra_social_prestaciones"></td>
                                                    <template v-if="informacion_detallada_abonos_lineas == 1">
                                                        <template v-if="AbonosLineas.id_obra_social != id_obra_social_particular">
                                                            <td v-text="AbonosLineas.orden_medica_descripcion"></td>
                                                            <template v-if="AbonosLineas.orden_medica == 1">
                                                                <td v-text="AbonosLineas.orden_medica_fecha"></td>
                                                            </template>
                                                            <template v-else>
                                                                <td></td>
                                                            </template>
                                                            <td v-text="AbonosLineas.autorizado_descripcion"></td>
                                                            <template v-if="AbonosLineas.autorizado == 1">
                                                                <td v-text="AbonosLineas.autorizado_fecha"></td>
                                                            </template>
                                                            <template v-else>
                                                                <td></td>
                                                            </template>
                                                            <td v-text="AbonosLineas.tipo_facturacion_descripcion"></td>
                                                            <td v-text="AbonosLineas.pago_descripcion"></td>
                                                            <template v-if="AbonosLineas.pago == 1">
                                                                <td v-text="AbonosLineas.pago_fecha"></td>
                                                            </template>
                                                            <template v-else>
                                                                <td></td>
                                                            </template>
                                                        </template>
                                                        <template v-else>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        </template>
                                                    </template>
                                                    <td v-text="AbonosLineas.tipo_vencimiento_descripcion"></td>
                                                    <td v-text="AbonosLineas.cantidad"></td>
                                                    <template v-if="AbonosLineas.tipo_vencimiento == 1">
                                                        <td></td>
                                                    </template>
                                                    <template v-if="AbonosLineas.tipo_vencimiento != 1">
                                                        <td v-text="AbonosLineas.fecha_vencimiento"></td>
                                                    </template>
                                                    <td v-text="AbonosLineas.coseguro"></td>
                                                    <td v-if="descuentos_prestaciones == 1" v-text="AbonosLineas.tipo_descuento_descripcion"></td>
                                                    <td v-if="descuentos_prestaciones == 1" v-text="AbonosLineas.descuento"></td>
                                                    <td v-text="AbonosLineas.total"></td>
                                                    <td>
                                                        <button @click="dropLineas(index)" type="button" class="btn btn-danger btn-md" title="Elimna prestación">
                                                            <i class="cil-x"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>    
                                    </template>
                                    <br>
                                    <template v-if="total > 0">
                                        <div class="form-group row">
                                            <label class="col-md-8"></label>
                                            <label class="col-md-1 form-control-label" style="color: blue;">$ Prestaciones</label>
                                            <div class="col-md-2">
                                                <input type="number" v-model="total_sin_descuento" class="form-control" style="color: blue;" readonly>
                                            </div>
                                        </div>
                                    </template>
                                </fieldset>
                                <template v-if="total > 0">
                                    <br>
                                    <fieldset class="border p-1">
                                        <legend  class="w-auto" style="color: blue;"><strong>Movimiento de Caja</strong></legend>
                                        <div class="form-group row">
											<label class="col-md-1 form-control-label">&nbsp;&nbsp;Tipo Mov.</label>
											<div class="col-md-3">
												<select class="form-control" v-model="tipo_movimiento_caja" v-on:change="cambioTipoComprobanteCaja()">
													<option value="1">MOVIMIENTO DE CAJA</option>
													<option value="2">FACTURA DE VENTA</option>
												</select>
											</div>
										</div>
                                        <div class="form-group row" v-if="tipo_movimiento_caja==2">
											<label class="col-md-1 form-control-label" style="color: blue;">&nbsp;&nbsp;Empresa</label>
											<div class="col-md-5">
												<select class="form-control" id="selectIdEmpresaFacturacion" v-model="id_empresa_facturacion_caja" style="color: blue;" v-on:change="getLetra()">
													<option v-for="empresafacturacion in arrayEmpresaFacturacion" :key="empresafacturacion.id" :value="empresafacturacion.id" v-text="empresafacturacion.descripcion"></option>
												</select>
											</div>
										</div>
                                        <div class="form-group row">
											<template v-if="tipo_movimiento_caja == 2">
												<label class="col-md-1 form-control-label">&nbsp;&nbsp;Letra</label>
												<div class="col-md-1">
													<input type="text" v-model="letra_caja" class="form-control" readonly/>
												</div>
												<label class="col-md-1 form-control-label">Sucursal</label>
											</template>
											<template v-else>
												<label class="col-md-1 form-control-label">&nbsp;&nbsp;Sucursal</label>
											</template>
        	  	  	  	  	  	  	  	  	<div class="col-md-1">
        	  	  	  	  	  	  	  	  	  	<input type="number" v-model="sucursal_caja" class="form-control" min="1" max="999" @change="getSucursalCaja('movimientos_caja')"/>
        	  	  	  	  	  	  	  	  	</div>
        	  	  	  	  	  	  	  	  	<label class="col-md-1 form-control-label">Numero</label>
        	  	  	  	  	  	  	  	  	<div class="col-md-2">
        	  	  	  	  	  	  	  	  	  	<input type="number" v-model="numero_caja" class="form-control" min="1" max="99999999" :disabled="isDisableNumero_Caja"/>
        	  	  	  	  	  	  	  	  	</div>
        	  	  	  	  	  	  	  	</div>
                                        <template v-if="tipo_movimiento_caja==2">
											<hr>
											<div class="form-group row">
												<label class="col-md-1 form-control-label">&nbsp;&nbsp;Concepto</label>
												<div class="col-md-6">
													<textarea class="col-md-12" v-model="descripcion_linea_caja"></textarea>
												</div>
												<template v-if="id_condicion_iva_empresa_facturacion_caja==id_condicion_iva_ri">
													<label class="col-md-1 form-control-label" for="text-input">Tasa de IVA</label>
													<div class="col-md-3">
														<select class="form-control" id="selectIdTasaIVA" v-model="id_tasa_iva_caja" v-on:change="getTasaIVA()">
															<option value="0" disabled>Seleccione Tasa de IVA</option>
															<option v-for="tasaiva in arrayTasaIVA" :key="tasaiva.id" :value="tasaiva.id" v-text="tasaiva.descripcion"></option>
														</select>
													</div>
												</template>
											</div>
										</template>
        	  	  	  	  	  	  	  	<hr>
                                        <template v-if="descuentos_generales == 1">
                                            <div class="form-group row">
                                                <label class="col-md-1 form-control-label">&nbsp;&nbsp;Desc./Recargo</label>
                                                <div class="col-md-2">
                                                    <select class="form-control" v-model="descuento_recargo" v-on:change="calculoTotal()">
                                                        <option value="1">DESCUENTO</option>
                                                        <option value="2">RECARGO</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-md-1 form-control-label" v-if="descuento_recargo == 1">&nbsp;&nbsp;Tipo Desc.</label>
                                                <label class="col-md-1 form-control-label" v-else>&nbsp;&nbsp;Tipo Recargo.</label>
                                                <div class="col-md-2">
                                                    <select class="form-control" v-model="tipo_descuento" v-on:change="calculoTotal()">
                                                        <option value="1">PORCENTAJE</option>
                                                        <option value="2">IMPORTE</option>
                                                    </select>
                                                </div>
                                                <template v-if="descuento_recargo == 1">
                                                    <label class="col-md-1 form-control-label" for="text-input" v-if="tipo_descuento == 1">% Descuento</label>
                                                    <label class="col-md-1 form-control-label" for="text-input" v-else>$ Descuento</label>
                                                </template>
                                                <template v-else>
                                                    <label class="col-md-1 form-control-label" for="text-input" v-if="tipo_descuento == 1">% Recargo</label>
                                                    <label class="col-md-1 form-control-label" for="text-input" v-else>$ Recargo</label>
                                                </template>
                                                <div class="col-md-1">
                                                    <input type="number" class="form-control" v-model="descuento" placeholder="Porc" min="1" max="99" v-on:change="calculoTotal()" v-if="tipo_descuento == 1">
                                                    <input type="number" class="form-control" v-model="descuento" placeholder="Cant" min="1" max="99999" v-on:change="calculoTotal()" v-else>
                                                </div>
                                            </div>
                                        </template>
                                        <div class="form-group row" v-if="tipo_movimiento_caja==2 && id_condicion_iva_empresa_facturacion_caja==id_condicion_iva_ri">
											<label class="col-md-1 form-control-label" for="text-input" style="color: blue;">&nbsp;&nbsp;Gravado</label>
        	  	  	  	  	  	  	  	  	<div class="col-md-2">
        	  	  	  	  	  	  	  	  	  	<input type="number" v-model="gravado_caja" class="form-control" style="color: blue;" readonly/>
        	  	  	  	  	  	  	  	  	</div>
											<label class="col-md-1 form-control-label" for="text-input" style="color: blue;">IVA</label>
        	  	  	  	  	  	  	  	  	<div class="col-md-2">
        	  	  	  	  	  	  	  	  	  	<input type="number" v-model="iva_caja" class="form-control" style="color: blue;" readonly/>
        	  	  	  	  	  	  	  	  	</div>
											<label class="col-md-1 form-control-label" for="text-input" style="color: blue;">Exento</label>
        	  	  	  	  	  	  	  	  	<div class="col-md-2">
        	  	  	  	  	  	  	  	  	  	<input type="number" v-model="exento_caja" class="form-control" style="color: blue;" readonly/>
        	  	  	  	  	  	  	  	  	</div>
										</div>
                                        <div class="form-group row">
                                            <label class="col-md-1 form-control-label" style="color: blue;">&nbsp;&nbsp;Total</label>
                                            <div class="col-md-2">
                                                <input type="number" v-model="total" class="form-control" style="color: blue;" readonly>
                                            </div>
                                            <label class="col-md-1 form-control-label">Condicion</label>
                                            <div class="col-md-3">
                                                <select class="form-control" v-model="condicion_caja" v-on:change="ControlEntrega">
                                                    <option value="1">Contado</option>
                                                    <option value="2">Cuenta Corriente</option>
                                                    <option value="3">Contado con entrega</option>
                                                </select>
                                            </div>
                                            <template v-if="condicion_caja == 3">
                                                <label class="col-md-1 form-control-label" style="color: blue;">Saldo</label>
                                                <div class="col-md-3">
                                                    <div class="input-group">
                                                        <input type="number" v-model="entrega_caja" class="form-control" style="color: blue;" readonly>
                                                    </div>
                                                </div>
                                            </template>

                                        </div>
                                        <template v-if="condicion_caja != 2">
                                            <hr>
                                            <div class="form-group row">
                                                <label class="col-md-1 form-control-label">&nbsp;&nbsp;Efectivo</label>
                                                <div class="col-md-3">
                                                    <div class="input-group">
                                                        <template v-if="tipo_forma_pago == 1">
                                                            <input type="number" v-model="efectivo_efectivo_caja" class="form-control" v-on:blur="ControlEntrega">
                                                        </template>
                                                        <template v-else>
                                                            <input type="number" v-model="efectivo_caja" class="form-control" v-on:blur="ControlEntrega">
                                                        </template>
                                                    </div>
                                                </div>
                                                <div class="col-md-3"></div>
                                                <label class="col-md-1 form-control-label">Tarjetas</label>
                                                <div class="col-md-3">
                                                    <div class="input-group">
                                                        <template v-if="tipo_forma_pago == 1">
                                                            <input type="number" v-model="efectivo_tarjeta_caja" class="form-control" v-on:blur="ControlEntrega">
                                                        </template>
                                                        <template v-else>
                                                            <input type="number" v-model="tarjetas_caja" class="form-control" readonly>
                                                            <button type="button" @click="abrirModal('nuevo_movimiento_tarjetas_grilla')" class="btn btn-info">
                                                                <i class="cil-library-add"></i>
                                                            </button>
                                                        </template>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-md-1 form-control-label">&nbsp;&nbsp;Bancos</label>
                                                <div class="col-md-3">
                                                    <div class="input-group">
                                                        <template v-if="tipo_forma_pago == 1">
                                                            <input type="number" v-model="efectivo_bancos_caja" class="form-control" v-on:blur="ControlEntrega">
                                                        </template>
                                                        <template v-else>
                                                            <input type="number" v-model="bancos_caja" class="form-control" readonly>
                                                            <button type="button" @click="abrirModal('nuevo_movimiento_bancos_propios_grilla')" class="btn btn-info">
                                                                <i class="cil-library-add"></i>
                                                            </button>
                                                        </template>
                                                    </div>
                                                </div>
                                                <div class="col-md-3"></div>
                                                <label class="col-md-1 form-control-label">Cheques</label>
                                                <div class="col-md-3">
                                                    <div class="input-group">
                                                        <template v-if="tipo_forma_pago == 1">
                                                            <input type="number" v-model="efectivo_cheques_caja" class="form-control" v-on:blur="ControlEntrega">
                                                        </template>
                                                        <template v-else>
                                                            <input type="number" v-model="cheques_caja" class="form-control" readonly>
                                                            <button type="button" @click="abrirModal('nuevo_movimiento_cheques_terceros_grilla')" class="btn btn-info">
                                                                <i class="cil-library-add"></i>
                                                            </button>
                                                        </template>
                                                    </div>
                                                </div>
                                            </div>
                                                <div class="form-group row">
                                                <label class="col-md-1 form-control-label">&nbsp;&nbsp;Otros</label>
                                                <div class="col-md-3">
                                                    <div class="input-group">
                                                        <template v-if="tipo_forma_pago == 1">
                                                            <input type="number" v-model="efectivo_otros_caja" class="form-control" v-on:blur="ControlEntrega">
                                                        </template>
                                                        <template v-else>
                                                            <input type="number" v-model="otros_caja" class="form-control" v-on:blur="ControlEntrega">
                                                        </template>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                    </fieldset>
                                </template>
                                <br>
                                <div class="form-group row">
                                    <label class="col-md-2 form-control-label">Observaciones Generales</label>
                                    <div class="col-md-10">
                                        <textarea class="col-md-12" placeholder="Obervacion a tener en cuenta" v-model="observacion"></textarea>
                                    </div>
                                </div>
                            </template>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" v-if="tipoAccion==1" class="btn btn-success" @click="insertCampos()">
                            <i class="cil-check-alt"></i>&nbsp;Guardar
                        </button>
                        <button type="button" class="btn btn-danger" @click="cerrarModal('pacientes')">
                            <i class="cil-x"></i>&nbsp;Cerrar
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <!--MODAL DE CONSULTA-->
        <div class="modal fade" tabindex="-1" :class="{'mostrar' : modal==2}" role="dialog" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true" id="modalConsultaAbono">
            <div class="modal-dialog" role="document" style="max-width: 95%; top: 25px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" v-text="tituloModal"></h4>
                        <button type="button" class="close" @click="cerrarModal('pacientes')" aria-label="Close" style="color: rgb(255, 255, 255);">
                            <span aria-hidden="true"><i class="cil-x"></i></span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <div v-show="error" class="alert alert-danger">
                            <ul>
                                <div v-for="error in errors" :key="error" v-text="error"></div>
                            </ul>
                        </div>

                        <form action="" method="post" enctype="multipart/form-data" class="form-horizontal" name="formLineasAbonosConsulta">
                            <fieldset class="border p-1">
                                <legend class="w-auto" style="color: blue;"><strong>Datos Generales</strong></legend>
                                <div class="form-group row">
                                    <label class="col-md-1 form-control-label">&nbsp;&nbsp;Fecha</label>
                                    <div class="col-md-2">
                                        <input type="text" v-model="fecha" class="form-control" readonly>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-1 form-control-label" for="text-input">&nbsp;&nbsp;Numero</label>
                                    <div class="col-md-2">
                                        <input type="number" v-model="numero" class="form-control" readonly>
                                    </div>
                                </div>
                                <hr>
                                <div class="form-group row">
                                    <label class="col-md-1 form-control-label">&nbsp;&nbsp;DNI</label>
                                    <div class="col-md-3">
                                        <input type="number" v-model="dni" class="form-control" placeholder="DNI del paciente" min="1" max="99999999" readonly>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-1 form-control-label">&nbsp;&nbsp;Paciente</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="paciente" class="form-control" maxlength="100" readonly>
                                    </div>
                                </div>
                            </fieldset>
                            <br>
                            <fieldset class="border p-1">
                                <legend class="w-auto" style="color: blue;"><strong>Prestaciones</strong></legend>
                                <table class="table table-responsive-sm table-striped table-sm">
                                    <thead>
                                        <tr>
                                            <th>Especialidad</th>
                                            <th>Profesional</th>
                                            <th>Obra Social</th>
                                            <th>Prestacion</th>
                                            <th v-if="informacion_detallada_abonos_lineas == 1">O. M.</th>
                                            <th v-if="informacion_detallada_abonos_lineas == 1">Autorizado</th>
                                            <th v-if="informacion_detallada_abonos_lineas == 1">T. Facturacion</th>
                                            <th v-if="informacion_detallada_abonos_lineas == 1">Pagado</th>
                                            <th>Tipo Venc.</th>
                                            <th>Cantidad</th>
                                            <th>Pendientes</th>
                                            <th>Fecha Venc</th>
                                            <th>Coseguro</th>
                                            <th v-if="descuentos_prestaciones == 1">T. Desc.</th>
                                            <th v-if="descuentos_prestaciones == 1">% Desc.</th>
                                            <th>Total</th>
                                            <th>Estado</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(AbonosLineas) in arrayAbonosLineas" :key="AbonosLineas.id">
                                            <td v-text="AbonosLineas.especialidad"></td>
                                            <td v-text="AbonosLineas.medico"></td>
                                            <td v-text="AbonosLineas.obra_social"></td>
                                            <td v-text="AbonosLineas.obra_social_prestaciones"></td>
                                            <template v-if="informacion_detallada_abonos_lineas == 1">
                                                <template v-if="AbonosLineas.id_obra_social != id_obra_social_particular">
                                                    <td v-text="AbonosLineas.orden_medica_descripcion"></td>
                                                    <td v-text="AbonosLineas.autorizado_descripcion"></td>
                                                    <td v-text="AbonosLineas.tipo_facturacion_descripcion"></td>
                                                    <td v-text="AbonosLineas.pago_descripcion"></td>
                                                </template>
                                                <template v-else>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                </template>
                                            </template>
                                            <td v-text="AbonosLineas.tipo_vencimiento_descripcion"></td>
                                            <td v-text="AbonosLineas.cantidad"></td>
                                            <td v-text="AbonosLineas.saldo_cantidad"></td>
                                            <template v-if="AbonosLineas.tipo_vencimiento == 1">
                                                <td></td>
                                            </template>
                                            <template v-if="AbonosLineas.tipo_vencimiento != 1">
                                                <td v-text="AbonosLineas.fecha_vencimiento"></td>
                                            </template>
                                            <td v-text="AbonosLineas.coseguro"></td>
                                            <td v-if="descuentos_prestaciones == 1" v-text="AbonosLineas.tipo_descuento_descripcion"></td>
                                            <td v-if="descuentos_prestaciones == 1" v-text="AbonosLineas.descuento"></td>
                                            <td v-text="AbonosLineas.total"></td>
                                            <td v-text="AbonosLineas.estado"></td>
                                            <td>
                                                <button type="button" @click="abrirModal('consulta_prestaciones',AbonosLineas)" class="btn btn-success btn-md" title="Consulta prestaciones" v-if="informacion_detallada_abonos_lineas == 1 && AbonosLineas.id_obra_social != id_obra_social_particular">
                                                    <i class="cil-info"></i>
                                                </button>	  
                                                <button type="button" @click="abrirModal('edita_abono', AbonosLineas)" class="btn btn-info btn-md" title="Edita cantidades">
                                                    <i class="cil-pencil"></i>
                                                </button>
                                                <button type="button" @click="impresiones('sesiones', AbonosLineas.id)" class="btn btn-success btn-md" title="Listado de registros" v-if="AbonosLineas.cantidad != AbonosLineas.saldo_cantidad">
                                                    <i class="cib-adobe-acrobat-reader"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </fieldset>
                            <br>
                            <template v-if="total > 1">
                                <fieldset class="border p-1">
                                    <legend class="w-auto" style="color: blue;"><strong>Totales</strong></legend>
                                    <template v-if="descuento > 0">
                                        <div class="form-group row">
                                            <label class="col-md-1 form-control-label" style="color: blue;">&nbsp;&nbsp;$ Prestaciones</label>
                                            <div class="col-md-2">
                                                <input type="number" v-model="total_sin_descuento" class="form-control" style="color: blue;" readonly>
                                            </div>
                                            
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-1 form-control-label">&nbsp;&nbsp;Desc./Recargo</label>
                                            <div class="col-md-2">
                                                <select class="form-control" v-model="descuento_recargo" disabled>
                                                    <option value="1">DESCUENTO</option>
                                                    <option value="2">RECARGO</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-1 form-control-label" v-if="descuento_recargo == 1">&nbsp;&nbsp;Tipo Desc.</label>
                                            <label class="col-md-1 form-control-label" v-else>&nbsp;&nbsp;Tipo Recargo.</label>
                                            <div class="col-md-2">
                                                <select class="form-control" v-model="tipo_descuento" disabled>
                                                    <option value="1">PORCENTAJE</option>
                                                    <option value="2">IMPORTE</option>
                                                </select>
                                            </div>
                                            <template v-if="descuento_recargo == 1">
                                                <label class="col-md-1 form-control-label" v-if="tipo_descuento == 1">% Descuento</label>
                                                <label class="col-md-1 form-control-label" v-else>$ Descuento</label>
                                            </template>
                                            <template v-else>
                                                <label class="col-md-1 form-control-label" v-if="tipo_descuento == 1">% Recargo</label>
                                                <label class="col-md-1 form-control-label" v-else>$ Recargo</label>
                                            </template>
                                            <div class="col-md-1">
                                                <input type="number" class="form-control" v-model="descuento" disabled>
                                            </div>
                                        </div>
                                    </template>
                                    <div class="form-group row">
                                        <label class="col-md-1 form-control-label" v-if="descuento > 0" style="color: blue;">&nbsp;&nbsp;Total Final</label>
                                        <label class="col-md-1 form-control-label" v-else style="color: blue;">&nbsp;&nbsp;Total</label>
                                        <div class="col-md-2">
                                            <input type="number" v-model="total" class="form-control" style="color: blue;" readonly>
                                        </div>
                                        <label class="col-md-1 form-control-label" style="color: blue;">Mov. caja</label>
                                        <div class="col-md-5">
                                            <input type="text" v-model="detalle_movimiento_caja" class="form-control" style="color: blue;" readonly>
                                        </div>
                                    </div>
                                    <template v-if="arrayMovimientoCajaLineas.length > 0">
                                        <br>
                                        <hr>
                                        <h4 style="color: blue; text-align: center;"><strong>Actualizaciones de coseguros</strong></h4>
                                        <table class="table table-responsive-sm table-striped table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Fecha</th>
                                                    <th>Comprobante</th>
                                                    <th>Obra Social</th>
                                                    <th>Prestacion</th>
                                                    <th>Sesiones</th>
                                                    <th>Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(CajaAbonosLineas) in arrayMovimientoCajaLineas" :key="CajaAbonosLineas.id">
                                                    <td v-text="CajaAbonosLineas.fecha"></td>
                                                    <td v-text="CajaAbonosLineas.comprobante"></td>
                                                    <td v-text="CajaAbonosLineas.obra_social"></td>
                                                    <td v-text="CajaAbonosLineas.obra_social_prestacion"></td>
                                                    <td v-text="CajaAbonosLineas.saldo_cantidad_abonos_lineas"></td>
                                                    <td v-text="CajaAbonosLineas.total"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </template>
                                </fieldset>
                            </template>
                            <br>
                            <div class="form-group row">
                                <label class="col-md-1 form-control-label">Observacion</label>
                                <div class="col-md-10">
                                    <textarea class="col-md-12" placeholder="Obervacion a tener en cuenta" v-model="observacion" readonly></textarea>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" @click="cerrarModal('pacientes')">
                            <i class="cil-x"></i>&nbsp;Cerrar
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <!-- Consulta Detalle de prestacion -->
        <div class="modal fade" tabindex="-1" :class="{'mostrar' : modalConsultaPrestacion==1}" role="dialog" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true" id="modalLineasAbonosListadoOM">
            <div class="modal-dialog" role="document" style="max-width: 90%; top: 25px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" v-text="tituloModalConsultaPrestacion"></h4>
                        <button type="button" class="close" @click="cerrarModal('consulta_prestaciones')" aria-label="Close" style="color: rgb(255, 255, 255);">
                            <span aria-hidden="true"><i class="cil-x"></i></span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <div v-show="error" class="alert alert-danger">
                            <ul>
                                <div v-for="error in errors" :key="error" v-text="error"></div>
                            </ul>
                        </div>

                        <form action="" method="post" enctype="multipart/form-data" class="form-horizontal" name="formLineasAbonosListadoOM">
                            <fieldset class="border p-1">
                                <legend class="w-auto" style="color: blue;"><strong>Detalle</strong></legend>
                                <div class="form-group row">
                                    <label class="col-md-2 form-control-label">&nbsp;&nbsp;Orden Medica</label>
                                    <div class="col-md-1">
                                        <select class="form-control" v-model="orden_medica_linea" disabled>
                                            <option value="1">SI</option>
                                            <option value="2">NO</option>
                                        </select>
                                    </div>
                                    <template v-if="orden_medica_linea==1">
                                        <label class="col-md-2 form-control-label">Fecha Orden Medica</label>
                                        <div class="col-md-2">
                                            <input type="text" v-model="orden_medica_fecha_linea" class="form-control" readonly>
                                        </div>
                                    </template>
                                </div>
                                <template v-if="orden_medica_linea==1">
                                    <hr>
                                    <div class="form-group row">
                                        <label class="col-md-2 form-control-label">&nbsp;&nbsp;Autorizado O. S.</label>
                                        <div class="col-md-1">
                                            <select class="form-control" v-model="autorizado_linea" disabled>
                                                <option value="1">SI</option>
                                                <option value="2">NO</option>
                                            </select>
                                        </div>
                                        <template  v-if="autorizado_linea==1">
                                            <label class="col-md-2 form-control-label">Fecha Autorizacion O. S.</label>
                                            <div class="col-md-2">
                                                <input type="text" v-model="autorizado_fecha_linea" class="form-control" readonly>
                                            </div>
                                            <label class="col-md-2 form-control-label" >Token Autorización O. S.</label>
                                            <div class="col-md-2">
                                                <input type="text" v-model="autorizado_token_linea" class="form-control" readonly>
                                            </div>
                                        </template>
                                    </div>
                                    <template v-if="autorizado_linea==1">
                                        <div class="form-group row">
                                            <label class="col-md-2 form-control-label">&nbsp;&nbsp;Sesiones Autorizadas O. S.</label>
                                            <div class="col-md-1">
                                                <input type="number" class="form-control" v-model="autorizado_sesiones_linea" readonly>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="form-group row">
                                            <label class="col-md-2 form-control-label">&nbsp;&nbsp;Tipo de facturación</label>
                                            <div class="col-md-3">
                                                <select class="form-control" v-model="tipo_facturacion_linea" disabled>
                                                    <option value="1">POR COLEGIO PROFESIONAL</option>
                                                    <option value="2">POR SISTEMA</option>
                                                </select>
                                            </div>
                                        </div>
                                        <template v-if="tipo_facturacion_linea == 1">
                                            <hr>
                                            <div class="form-group row">
                                                <label class="col-md-2 form-control-label">&nbsp;&nbsp;Pagado</label>
                                                <div class="col-md-1">
                                                    <select class="form-control" v-model="pago_linea" disabled>
                                                        <option value="1">SI</option>
                                                        <option value="2">NO</option>
                                                    </select>
                                                </div>
                                                <template  v-if="pago_linea==1">
                                                    <label class="col-md-2 form-control-label">Fecha Pago</label>
                                                    <div class="col-md-2">
                                                        <input type="text" v-model="pago_fecha_linea" class="form-control" readonly>
                                                    </div>
                                                </template>
                                            </div>
                                        </template>
                                    </template>
                                </template>
                            </fieldset>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" @click="cerrarModal('consulta_prestaciones')">
                            <i class="cil-x"></i>&nbsp;Cerrar
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <!--MODAL DE COPIA-->
        <div class="modal fade" tabindex="-1" :class="{'mostrar' : modal==4}" role="dialog" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true" id="modalCopiaAbono">
            <div class="modal-dialog" role="document" style="max-width: 90%; top: 25px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" v-text="tituloModal"></h4>
                        <button type="button" class="close" @click="cerrarModal('copia')" aria-label="Close" style="color: rgb(255, 255, 255);">
                            <span aria-hidden="true"><i class="cil-x"></i></span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <div v-show="error" class="alert alert-danger">
                            <ul>
                                <div v-for="error in errors" :key="error" v-text="error"></div>
                            </ul>
                        </div>

                        <form action="" method="post" enctype="multipart/form-data" class="form-horizontal" name="formCopiaAbono">
                            <div class="form-group row">
                                <label class="col-md-2 form-control-label" for="input">Especialidad</label>
                                <div class="col-md-3">
                                    <select class="form-control" id="selectIdEspecialidad" v-model="id_especialidad_copia" v-on:change="selectMedicos(2)">
                                        <option value="0">GENERAL</option>
                                        <option v-for="especialidades in arrayEspecialidades" :key="especialidades.id" :value="especialidades.id" v-text="especialidades.descripcion"></option>
                                    </select>
                                </div>
                                <div class="col-md-1"></div>
                                <label class="col-md-2 form-control-label" for="input">Profesional</label>
                                <div class="col-md-3">
                                    <select class="form-control" id="selectIdMedico" v-model="id_medico_copia" v-on:change="changeMedico()">
                                        <option value="0">GENERAL</option>
                                        <option v-for="medicos in arrayMedicos" :key="medicos.id" :value="medicos.id" v-text="medicos.medico"></option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-2 form-control-label">Desde Fecha Origen</label>
                                <div class="col-md-2">
                                    <date-picker 
                                        input-class="form-control" 
                                        v-model="desdeFechaOrigenCopia" 
                                        valueType = "format"
                                        :formatter="momentFormat">
                                    </date-picker>
                                </div>
                                <div class="col-md-2"></div>
                                <label class="col-md-2 form-control-label">Hasta Fecha Origen</label>
                                <div class="col-md-2">
                                    <date-picker 
                                        input-class="form-control" 
                                        v-model="hastaFechaOrigenCopia" 
                                        valueType = "format"
                                        :formatter="momentFormat">
                                    </date-picker>
                                </div>
                                &nbsp;&nbsp;&nbsp;&nbsp;
                                <button type="button" @click="obtieneAbonosCopia()" class="btn btn-success">
                                    <i class="cil-cloud-upload"></i>&nbsp;Buscar
                                </button>
                            </div>
                            <template v-if="arrayAbonosCopia.length > 0">
                                <hr>
                                <div class="form-group row">
                                    <label class="col-md-2 form-control-label">Fecha Abonos</label>
                                    <div class="col-md-2">
                                        <date-picker 
                                            input-class="form-control" 
                                            v-model="fechaAbonoCopia" 
                                            valueType = "format"
                                            :formatter="momentFormat">
                                        </date-picker>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-2 form-control-label">Tipo Vencimiento</label>
                                    <div class="col-md-2">
                                        <select class="form-control" v-model="tipoVencimientoCopia" disabled>
                                            <option value="1" >CANTIDAD</option>
                                            <option value="2">FECHA VENCIMIENTO</option>
                                            <option value="3">CANT. / FECHA VENC.</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2" v-if="tipoVencimientoCopia != 1">
                                        <date-picker 
                                            input-class="form-control" 
                                            v-model="fechaVencimientoCopia" 
                                            valueType = "format"
                                            :formatter="momentFormat">
                                        </date-picker>
                                    </div>
                                </div>
                                <hr>
                                <table class="table table-responsive-lg table-striped table-md">
                                    <thead>
                                        <tr>
                                            <th>Numero</th>
                                            <th>Fecha</th>
                                            <th>Alumno</th>
                                            <th>
                                                <input class="form-check-input" type="checkbox" v-model="seleccionarCopia" v-on:change="seleccionarTodoAbonos" style="height:15px; width:15px;">
                                                Seleccionar
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(AbonosCopia) in arrayAbonosCopia" :key="AbonosCopia.id">
                                            <td v-text="AbonosCopia.numero"></td>
                                            <td v-text="AbonosCopia.fecha"></td>
                                            <td v-text="AbonosCopia.apellido_nombre"></td>
                                            <td>
                                                <input class="form-check-input" type="checkbox" v-model="AbonosCopia.selecciona" style="height:18px; width:18px;">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </template>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" v-if="arrayAbonosCopia.length > 0" class="btn btn-success" @click="copiaAbonos()">
                            <i class="cil-check-alt"></i>&nbsp;Generar
                        </button>
                        <button type="button" class="btn btn-danger" @click="cerrarModal('copia')">
                            <i class="cil-x"></i>&nbsp;Cerrar
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <!--MODAL EDITA OPCIONES -->
        <div class="modal fade" tabindex="-1" :class="{'mostrar' : modal_edita==1}" role="dialog" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true" id="modalEditaLineasAbonos">
            <div class="modal-dialog" role="document" style="max-width: 90%; top: 25px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" v-text="tituloModal_edita"></h4>
                        <button type="button" class="close" @click="cerrarModal('edita_abono')" aria-label="Close" style="color: rgb(255, 255, 255);">
                            <span aria-hidden="true"><i class="cil-x"></i></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div v-show="error" class="alert alert-danger">
                            <ul>
                                <div v-for="error in errors" :key="error" v-text="error"></div>
                            </ul>
                        </div>

                        <form action="" method="post" enctype="multipart/form-data" class="form-horizontal" name="formEditaLineasAbonos">
                            <div class="form-group row">
                                <label class="col-md-1 form-control-label">Obra Social</label>
                                <div class="col-md-4">
                                    <input type="text" v-model="obra_social_edita" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-1 form-control-label">Prestación</label>
                                <div class="col-md-6">
                                    <input type="text" v-model="obra_social_prestacion_edita" class="form-control" readonly>
                                </div>
                            </div>
                            <br>
                            <fieldset class="border p-1">
                                <legend class="w-auto" style="color: blue;"><strong>Acción</strong></legend>
                                <!--
                                    --------------
                                    -- OPCIONES --
                                    --------------
                                    1_ EDITAR CANTIDADES DE SESIONES
                                    2_ EDITAR FECHA DE VENCIMIENTO
                                    3_ ASIGNAR TURNOS PREVIOS A ABONO
                                    4_ CONFIRMA ENTREGA ORDEN MEDICA
                                    5_ CONFIRMA AUTORIZACION
                                    6_ ACTUALIZA FORMA DE FACTURACION
                                    7_ CONFIRMA PAGO
                                -->
                                <div class="form-group row">
                                    <div class="col-md-1"></div>
                                    <div class="col-md-9">
                                        <select class="form-control" v-model="tipoAccion_edita">
                                            <option value="1" v-if="tipo_vencimiento_edita != 2">EDITAR CANTIDADES DE SESIONES</option>
                                            <option value="2" v-if="tipo_vencimiento_edita != 1">EDITAR FECHA DE VENCIMIENTO</option>
                                            <option value="3" >ASIGNAR TURNOS PREVIOS A ABONO</option>
                                            <option value="4" v-if="informacion_detallada_abonos_lineas==1 && orden_medica_edita == 2">CONFIRMA ENTREGA ORDEN MEDICA</option>
                                            <option value="5" v-if="informacion_detallada_abonos_lineas==1 && orden_medica_edita == 1 && autorizado_edita == 2">CONFIRMA AUTORIZACION</option> 
                                            <option value="6" v-if="informacion_detallada_abonos_lineas==1 && orden_medica_edita == 1 && autorizado_edita == 1 && pago_edita == 2">ACTUALIZA FORMA DE FACTURACION</option>
                                            <option value="7" v-if="informacion_detallada_abonos_lineas==1 && orden_medica_edita == 1 && autorizado_edita == 1 && tipo_facturacion_edita == 1 && pago_edita == 2">CONFIRMA PAGO</option>
                                        </select>
                                    </div>
                                </div>
                            </fieldset>
                            <br>
                            <fieldset class="border p-1">
                                <legend class="w-auto" style="color: blue;"><strong></strong></legend>

                                <!-------------------------------------->
                                <!-- 1_ EDITAR CANTIDADES DE SESIONES -->
                                <!-------------------------------------->
                                <template v-if="tipoAccion_edita == 1">
                                    <div class="form-group row">
                                        <label class="col-md-2 col-form-label">&nbsp;&nbsp;Tipo</label>
                                        <div class="col-md-9 col-form-label">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" v-model="tipo_edita" value="1">
                                                <label class="form-check-label">Agregar</label>
                                                <label class="col-md-1"></label>
                                                <input class="form-check-input" type="radio" v-model="tipo_edita" value="2">
                                                <label class="form-check-label">Quitar</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 form-control-label">&nbsp;&nbsp;Cantidad</label>
                                        <div class="col-md-2">
                                            <input type="number" class="form-control" v-model="cantidad_edita" placeholder="Cantidad" min="1" max="999">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 form-control-label">&nbsp;&nbsp;Observaciones</label>
                                        <div class="col-md-10">
                                            <textarea class="col-md-12" placeholder="Obervacion a tener en cuenta" v-model="observacion_edita"></textarea>
                                        </div>
                                    </div>
                                </template>

                                <!------------------------------------>
                                <!-- 2_ EDITAR FECHA DE VENCIMIENTO -->
                                <!------------------------------------>
                                <template v-if="tipoAccion_edita == 2">
                                    <div class="form-group row">
                                        <label class="col-md-2 form-control-label">&nbsp;&nbsp;Tipo de Vencimiento</label>
                                        <div class="col-md-3">
                                            <select class="form-control" v-model="tipo_vencimiento_edita">
                                                <option value="1" disabled>CANTIDAD</option>
                                                <option value="2" disabled>FECHA VENCIMIENTO</option>
                                                <option value="3" disabled>CANT. / FECHA VENC.</option>
                                            </select>
                                        </div>
                                        <label class="col-md-1"></label>
                                        <div class="col-md-2" v-if="tipo_vencimiento_edita != 1">
                                            <date-picker 
                                                input-class="form-control" 
                                                v-model="fecha_vencimiento_edita" 
                                                valueType = "format"
                                                :formatter="momentFormat">
                                            </date-picker>
                                        </div>
                                    </div>
                                </template>

                                <!--------------------------------------->
                                <!-- 3_ ASIGNAR TURNOS PREVIOS A ABONO -->
                                <!--------------------------------------->
                                <template v-if="tipoAccion_edita == 3">
                                    <div class="form-group row">
                                        <label class="col-md-1 form-control-label" for="text-input">&nbsp;&nbsp;Prestación</label>
                                        <div class="col-md-6">
                                            <select class="form-control" v-model="id_prestaciones_edita">
                                                <option value="0" disabled>Seleccione la prestacion</option>
                                                <option
                                                    v-for="prestacionesEdita in arrayPrestacionesParticular"
                                                    :key="prestacionesEdita.id"
                                                    :value="prestacionesEdita.id"
                                                    v-text="prestacionesEdita.descripcion">
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-md-1"></div>
                                        <label class="col-md-11 form-control-label" style="color: red;">&nbsp;&nbsp;Esté proceso va traer los turno de obra social PARTICULAR configurada con la prestación seleccionada que NO afecten ningún movimiento de caja</label>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-1 form-control-label">&nbsp;&nbsp;Desde Fecha</label>
                                        <div class="col-md-2">
                                            <date-picker 
                                                input-class="form-control" 
                                                v-model="desde_fecha" 
                                                valueType = "format"
                                                :formatter="momentFormat">
                                            </date-picker>
                                        </div>
                                        <div class="col-md-1"></div>
                                        <label class="col-md-1 form-control-label">Hasta Fecha</label>
                                        <div class="col-md-2">
                                            <date-picker 
                                                input-class="form-control" 
                                                v-model="hasta_fecha" 
                                                valueType = "format"
                                                :formatter="momentFormat">
                                            </date-picker>
                                        </div>
                                        <div class="col-md-1"></div>
                                        <button type="button" @click="getTurnosEdita()" class="btn btn-success" title="Buscar">
                                            <i class="cil-plus">&nbsp;Buscar</i>
                                        </button>
                                    </div>
                                    <!-- TURNOS FINALIZADOS -->
                                    <template v-if="arrayTurnosEdita.length > 0">
                                        <table class="table table-responsive-lg table-striped table-lg">
                                            <thead>
                                                <tr>
                                                    <th>Fecha</th>
                                                    <th>Especialidad</th>
                                                    <th>Profesional</th>
                                                    <th>Hora</th>
                                                    <th>Observación</th>
                                                    <th>
                                                        <input class="form-check-input" type="checkbox" v-model="seleccionarEdita" v-on:change="seleccionarTodoTurnosEdita" style="height:15px; width:15px;">
                                                        Seleccionar
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="TurnosEdita in arrayTurnosEdita" :key="TurnosEdita.id">
                                                    <td v-text="TurnosEdita.fecha"></td>
                                                    <td v-text="TurnosEdita.especialidad"></td>
                                                    <td v-text="TurnosEdita.medico"></td>
                                                    <td v-text="TurnosEdita.hora"></td>
                                                    <td v-text="TurnosEdita.observacion"></td>
                                                    <td>
                                                        <input class="form-check-input" type="checkbox" v-model="TurnosEdita.accion" style="height:18px; width:18px;">
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </template>
                                    <template v-else>
                                        <h3 style="text-align : center; color: #333CFF;">No hay turnos reservados</h3>
                                    </template>
                                </template>

                                <!-------------------------------------->
                                <!-- 4_ CONFIRMA ENTREGA ORDEN MEDICA -->
                                <!-------------------------------------->
                                <template v-if="tipoAccion_edita == 4">
                                    <div class="form-group row">
                                        <label class="col-md-2 form-control-label">&nbsp;&nbsp;Fecha OM</label>
                                        <div class="col-md-2">
                                            <date-picker 
                                                input-class="form-control" 
                                                v-model="orden_medica_fecha_edita" 
                                                valueType = "format"
                                                :formatter="momentFormat">
                                            </date-picker>
                                        </div>
                                    </div>
                                </template>

                                <!------------------------------>
                                <!-- 5_ CONFIRMA AUTORIZACION -->
                                <!------------------------------>
                                <template v-if="tipoAccion_edita == 5">
                                    <div class="form-group row">
                                        <label class="col-md-2 form-control-label">&nbsp;&nbsp;Fecha Autorización</label>
                                        <div class="col-md-2">
                                            <date-picker 
                                                input-class="form-control" 
                                                v-model="autorizado_fecha_edita" 
                                                valueType = "format"
                                                :formatter="momentFormat">
                                            </date-picker>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 form-control-label" >Token Autorización</label>
                                        <div class="col-md-2">
                                            <input type="text" v-model="autorizado_token_edita" class="form-control" maxlength="100" >
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 form-control-label">&nbsp;&nbsp;Sesiones Autorizadas</label>
                                        <div class="col-md-1">
                                            <input type="number" class="form-control" v-model="autorizado_sesiones_edita" min="1" max="999">
                                        </div>
                                    </div>
                                </template>

                                <!--------------------------------------->
                                <!-- 6_ ACTUALIZA FORMA DE FACTURACION -->
                                <!--------------------------------------->
                                <template v-if="tipoAccion_edita == 6">
                                    <div class="form-group row">
                                        <label class="col-md-1 form-control-label">&nbsp;&nbsp;Tipo de facturación</label>
                                        <div class="col-md-3">
                                            <select class="form-control" v-model="tipo_facturacion_edita">
                                                <option value="1">POR COLEGIO PROFESIONAL</option>
                                                <option value="2">POR SISTEMA</option>
                                            </select>
                                        </div>
                                    </div>
                                </template>

                                <!---------------------->
                                <!-- 7_ CONFIRMA PAGO -->
                                <!---------------------->
                                <template v-if="tipoAccion_edita == 7">
                                    <div class="form-group row">
                                        <label class="col-md-2 form-control-label">&nbsp;&nbsp;Fecha Pago</label>
                                        <div class="col-md-2">
                                            <date-picker 
                                                input-class="form-control" 
                                                v-model="pago_fecha_edita" 
                                                valueType = "format"
                                                :formatter="momentFormat">
                                            </date-picker>
                                        </div>
                                    </div>
                                </template>
                            </fieldset>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" v-if="tipoAccion_edita==1" class="btn btn-success" @click="editaCantidades()">
                            <i class="cil-check-alt"></i>&nbsp;Guardar
                        </button>
                        <button type="button" v-if="tipoAccion_edita==2" class="btn btn-success" @click="editaLineas()">
                            <i class="cil-check-alt"></i>&nbsp;Guardar
                        </button>
                        <button type="button" v-if="tipoAccion_edita==3" class="btn btn-success" @click="asignarTurnosEdita()">
                            <i class="cil-check-alt"></i>&nbsp;Asignar Turnos
                        </button>
                        <button type="button" v-if="tipoAccion_edita==4" class="btn btn-success" @click="entregaOrdenMedica()">
                            <i class="cil-check-alt"></i>&nbsp;Guardar
                        </button>
                        <button type="button" v-if="tipoAccion_edita==5" class="btn btn-success" @click="confirmaAutorizacion()">
                            <i class="cil-check-alt"></i>&nbsp;Guardar
                        </button>
                        <button type="button" v-if="tipoAccion_edita==6" class="btn btn-success" @click="editaTipoFacturacion()">
                            <i class="cil-check-alt"></i>&nbsp;Guardar
                        </button>
                        <button type="button" v-if="tipoAccion_edita==7" class="btn btn-success" @click="confirmaPago()">
                            <i class="cil-check-alt"></i>&nbsp;Guardar
                        </button>
                        <button type="button" class="btn btn-danger" @click="cerrarModal('edita_abono')">
                            <i class="cil-x"></i>&nbsp;Cerrar
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <!--GRILLA TARJETA-->
        <div class="modal fade" tabindex="-1" :class="{'mostrar' : modalTarjetas==1}" role="dialog" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true">
            <div class="modal-dialog" role="document" style="max-width: 90%; top: 25px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" v-text="tituloModalTarjetas"></h4>
                        <button type="button" class="close" @click="cerrarModal('nuevo_movimiento_tarjetas_grilla')" aria-label="Close" style="color: rgb(255, 255, 255);">
                            <span aria-hidden="true"><i class="cil-x"></i></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="container-fluid">
                            <div class="card">
                                <template v-if="tipoAccionTarjetas == 1">
                                    <div class="card-header">
                                        <i class="fa fa-align-justify"></i>
                                        &nbsp;<button type="button" @click="abrirModal('nuevo_movimiento_tarjetas')" class="btn btn-info">
                                            <i class="cil-plus"></i>&nbsp;Nuevo Movimiento
                                        </button>
                                    </div>
                                </template>
                                <div class="card-body">
                                    <table class="table table-responsive-sm table-striped table-sm">
                                        <thead>
                                            <tr>
                                                <th>Tarjeta</th>
                                                <th>Sucursal</th>
                                                <th>Numero</th>
                                                <th>Lote</th>
                                                <th>Cupon</th>
                                                <th>Cuotas</th>
                                                <th>Total</th>
                                                <template v-if="tipoAccionTarjetas == 1">
                                                    <th>Opciones</th>
                                                </template>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="arrayMovimientos_Tajetas.length > 0">
                                                <tr v-for="(movimientos_tarjetas,index) in arrayMovimientos_Tajetas" :key="movimientos_tarjetas.id">
                                                    <td v-text="movimientos_tarjetas.tarjeta_descripcion"></td>
                                                    <td v-text="movimientos_tarjetas.sucursal"></td>
                                                    <td v-text="movimientos_tarjetas.numero"></td>
                                                    <td v-text="movimientos_tarjetas.lote"></td>
                                                    <td v-text="movimientos_tarjetas.cupon"></td>
                                                    <td v-text="movimientos_tarjetas.cuotas"></td>
                                                    <td v-text="movimientos_tarjetas.total"></td>
                                                    <template v-if="tipoAccionTarjetas == 1">
                                                        <td>
                                                            <button type="button" class="btn btn-danger btn-sm" @click="dropMovimientoTarjeta(index)" title="Elimina registro">
                                                                <i class="cil-trash"></i>
                                                            </button> &nbsp;
                                                        </td>
                                                    </template>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" @click="cerrarModal('nuevo_movimiento_tarjetas_grilla')">
                            <i class="cil-x"></i>&nbsp;Cerrar
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <!--NUEVO MOVIMIENTO DE TARJETA-->
        <div class="modal fade" tabindex="-1" :class="{'mostrar' : modalTarjetas==2}" role="dialog" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true">
            <div class="modal-dialog" role="document" style="max-width: 90%; top: 25px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title w-100 text-center position-absolute" v-text="tituloModalTarjetas"></h4>
                        <button type="button" class="close" @click="cerrarModal('nuevo_movimiento_tarjetas')" aria-label="Close" style="color: rgb(255, 255, 255);">
                            <span aria-hidden="true"><i class="cil-x"></i></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div v-show="error" class="alert alert-danger">
                            <ul>
                                <div v-for="error in errors" :key="error" v-text="error"></div>
                            </ul>
                        </div>

                        <form action="" method="post" enctype="multipart/form-data" class="form-horizontal" name="formNuevoMovimientoTarjeta">
                            <div class="form-group row">
                                <label class="col-md-1 form-control-label">Tarjeta</label>
                                <div class="col-md-5">
                                    <select class="form-control" id="selectIdTarjeta" v-model="id_id_tarjeta_credito" v-on:change="getSucursalCaja('tarjetas_creditos_movimientos')">
                                        <option value="0" disabled>Seleccione la tarjeta</option>
                                        <option v-for="tarjetas in arrayTarjetas" :key="tarjetas.id" :value="tarjetas.id" v-text="tarjetas.descripcion"></option>
                                    </select>
                                </div>
                            </div>
                            <template v-if="id_id_tarjeta_credito > 0">
                                <div class="form-group row">
                                    <label class="col-md-1 form-control-label">Sucursal</label>
                                    <div class="col-md-1">
                                        <input type="number" v-model="sucursal_tarjeta_credito" class="form-control" min="1" max="999" @change="getSucursalCaja('tarjetas_creditos_movimientos')">
                                    </div>
                                    <div class="col-md-1"></div>
                                    <label class="col-md-1 form-control-label">Numero</label>
                                    <div class="col-md-2">
                                        <input type="number" v-model="numero_tarjeta_credito" class="form-control" min="1" max="99999999" :disabled="isDisableNumero_tarjeta_credito">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-1 form-control-label">Lote</label>
                                    <div class="col-md-2">
                                        <input type="number" v-model="lote_tarjeta_credito" class="form-control" min="1" max="99999999">
                                    </div>
                                    <div class="col-md-1"></div>
                                    <label class="col-md-1 form-control-label">Cupon</label>
                                    <div class="col-md-2">
                                        <input type="number" v-model="cupon_tarjeta_credito" class="form-control" min="1" max="99999999">
                                    </div>
                                    <div class="col-md-1"></div>
                                    <label class="col-md-1 form-control-label">Cuotas</label>
                                    <div class="col-md-1">
                                        <input type="number" v-model="cuotas_tarjeta_credito" class="form-control" min="1" max="99">
                                    </div>
                                </div>
                                <hr>
                                <div class="form-group row">
                                    <label class="col-md-1 form-control-label">Total</label>
                                    <div class="col-md-2">
                                        <input type="number" v-model="total_tarjeta_credito" class="form-control">
                                    </div>
                                </div>
                            </template>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" @click="insertMovimientoTarjeta()">
                            <i class="cil-check-alt"></i>&nbsp;Guardar
                        </button>
                        <button type="button" class="btn btn-danger" @click="cerrarModal('nuevo_movimiento_tarjetas')">
                            <i class="cil-x"></i>&nbsp;Cerrar
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <!--GRILLA BANCOS-->
        <div class="modal fade" tabindex="-1" :class="{'mostrar' : modalBancosPropios==1}" role="dialog" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true">
            <div class="modal-dialog" role="document" style="max-width: 90%; top: 25px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" v-text="tituloModalBancosPropios"></h4>
                        <button type="button" class="close" @click="cerrarModal('nuevo_movimiento_bancos_propios_grilla')" aria-label="Close" style="color: rgb(255, 255, 255);">
                            <span aria-hidden="true"><i class="cil-x"></i></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="container-fluid">
                            <div class="card">
                                <template v-if="tipoAccionBancosPropios == 1">
                                    <div class="card-header">
                                        <i class="fa fa-align-justify"></i>
                                        &nbsp;<button type="button" @click="abrirModal('nuevo_movimiento_bancos_propios')" class="btn btn-info">
                                            <i class="cil-plus"></i>&nbsp;Nuevo Movimiento
                                        </button>
                                    </div>
                                </template>
                                <div class="card-body">
                                    <table class="table table-responsive-sm table-striped table-sm">
                                        <thead>
                                            <tr>
                                                <th>Banco</th>
                                                <th>Tipo Comprobante</th>
                                                <th>Sucursal</th>
                                                <th>Numero</th>
                                                <th>Total</th>
                                                <template v-if="tipoAccionBancosPropios == 1">
                                                    <th>Opciones</th>
                                                </template>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="arrayMovimientos_Bancos_Propios.length > 0">
                                                <tr v-for="(movimientos_bancos_propios,index) in arrayMovimientos_Bancos_Propios" :key="movimientos_bancos_propios.id">
                                                    <td v-text="movimientos_bancos_propios.banco_propio_descripcion"></td>
                                                    <td v-text="movimientos_bancos_propios.tipo_comprobante_descripcion"></td>
                                                    <td v-text="movimientos_bancos_propios.numero"></td>
                                                    <td v-text="movimientos_bancos_propios.sucursal"></td>
                                                    <td v-text="movimientos_bancos_propios.total"></td>
                                                    <template v-if="tipoAccionBancosPropios == 1">
                                                        <td>
                                                            <button type="button" class="btn btn-danger btn-sm" @click="dropMovimientoBancoPropio(index)" title="Elimina registro">
                                                                <i class="cil-trash"></i>
                                                            </button>
                                                        </td>
                                                    </template>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" @click="cerrarModal('nuevo_movimiento_bancos_propios_grilla')">
                            <i class="cil-x"></i>&nbsp;Cerrar
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <!--NUEVO MOVIMIENTO DE BANCOS-->
        <div class="modal fade" tabindex="-1" :class="{'mostrar' : modalBancosPropios==2}" role="dialog" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true">
            <div class="modal-dialog" role="document" style="max-width: 90%; top: 25px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title w-100 text-center position-absolute" v-text="tituloModalTarjetas"></h4>
                        <button type="button" class="close" @click="cerrarModal('nuevo_movimiento_bancos_propios')" aria-label="Close" style="color: rgb(255, 255, 255);">
                            <span aria-hidden="true"><i class="cil-x"></i></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div v-show="error" class="alert alert-danger">
                            <ul>
                                <div v-for="error in errors" :key="error" v-text="error"></div>
                            </ul>
                        </div>

                        <form action="" method="post" enctype="multipart/form-data" class="form-horizontal" name="formNuevoMovimientoBancoPropio">
                            <div class="form-group row">
                                <label class="col-md-1 form-control-label">Banco</label>
                                <div class="col-md-5">
                                    <select class="form-control" id="selectIdBancoPropio" v-model="id_id_banco_propio">
                                        <option value="0" disabled>Seleccione el banco</option>
                                        <option v-for="bancos in arrayBancos_Propios" :key="bancos.id" :value="bancos.id" v-text="bancos.descripcion"></option>
                                    </select>
                                </div>
                            </div>

                            <template v-if="id_id_banco_propio > 0">
                                <div class="form-group row">
                                    <label class="col-md-1 form-control-label">Comprobante</label>
                                    <div class="col-md-5">
                                        <select class="form-control" id="selectIdTipoComprobanteBanco" v-model="id_tipo_comprobante_banco_propio" v-on:change="getSucursalCaja('bancos_propios_movimientos')">
                                            <option value="0" disabled>Seleccione el tipo de comprobante</option>
                                            <option v-for="tipocomprobantes_bancos in arrayTipoComprobantes_Bancos" :key="tipocomprobantes_bancos.id" :value="tipocomprobantes_bancos.id" v-text="tipocomprobantes_bancos.descripcion"></option>
                                        </select>
                                    </div>
                                </div>
                            </template>
                            <template v-if="id_id_banco_propio > 0 && id_tipo_comprobante_banco_propio > 0">
                                <div class="form-group row">
                                    <label class="col-md-1 form-control-label">Sucursal</label>
                                    <div class="col-md-1">
                                        <input type="number" v-model="sucursal_banco_propio" class="form-control" min="1" max="999" @change="getSucursalCaja('bancos_propios_movimientos')">
                                    </div>
                                    <div class="col-md-1"></div>
                                    <label class="col-md-1 form-control-label">Numero</label>
                                    <div class="col-md-2">
                                        <input type="number" v-model="numero_banco_propio" class="form-control" min="1" max="99999999" :disabled="isDisableNumero_bancos_propios">
                                    </div>
                                </div>
                                <hr>
                                <div class="form-group row">
                                    <label class="col-md-1 form-control-label">Total</label>
                                    <div class="col-md-2">
                                        <input type="number" v-model="total_banco_propio" class="form-control">
                                    </div>
                                </div>
                            </template>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" @click="insertMovimientoBancoPropio()">
                            <i class="cil-check-alt"></i>&nbsp;Guardar
                        </button>
                        <button type="button" class="btn btn-danger" @click="cerrarModal('nuevo_movimiento_bancos_propios')">
                            <i class="cil-x"></i>&nbsp;Cerrar
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <!--GRILLA CHEQUES DE TERCEROS-->
        <div class="modal fade" tabindex="-1" :class="{'mostrar' : modalChequesTerceros==1}" role="dialog" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true">
            <div class="modal-dialog" role="document" style="max-width: 90%; top: 25px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" v-text="tituloModalChequesTerceros"></h4>
                        <button type="button" class="close" @click="cerrarModal('nuevo_movimiento_cheques_terceros_grilla')" aria-label="Close" style="color: rgb(255, 255, 255);">
                            <span aria-hidden="true"><i class="cil-x"></i></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="container-fluid">
                            <div class="card">
                                <template v-if="tipoAccionChequesTerceros == 1">
                                    <div class="card-header">
                                        <i class="fa fa-align-justify"></i>
                                        &nbsp;<button type="button" @click="abrirModal('nuevo_movimiento_cheques_terceros')" class="btn btn-info">
                                            <i class="cil-plus"></i>&nbsp;Nuevo Movimiento
                                        </button>
                                    </div>
                                </template>
                                <div class="card-body">
                                    <div v-show="error" class="alert alert-danger">
                                        <ul>
                                            <div v-for="error in errors" :key="error" v-text="error"></div>
                                        </ul>
                                    </div>
                                    <!--NUEVOS CHEQUES DE TERCEROS-->
                                    <table class="table table-responsive-sm table-striped table-sm">
                                        <thead>
                                            <tr>
                                                <th>Banco</th>
                                                <th>Sucursal</th>
                                                <th>Numero</th>
                                                <th>Cuenta</th>
                                                <th>F. Emision</th>
                                                <th>F. Cobro</th>
                                                <th>Importe</th>
                                                <template v-if="tipoAccionChequesTerceros == 1">
                                                    <th>Opciones</th>
                                                </template>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="arrayMovimientos_Cheques_Terceros.length > 0">
                                                <tr v-for="(movimientos_cheques_terceros,index) in arrayMovimientos_Cheques_Terceros" :key="movimientos_cheques_terceros.id">
                                                    <td v-text="movimientos_cheques_terceros.banco_descripcion"></td>
                                                    <td v-text="movimientos_cheques_terceros.banco_sucursal_descripcion"></td>
                                                    <td v-text="movimientos_cheques_terceros.numero"></td>
                                                    <td v-text="movimientos_cheques_terceros.numero_cuenta"></td>
                                                    <td v-text="movimientos_cheques_terceros.fecha"></td>
                                                    <td v-text="movimientos_cheques_terceros.fecha_cobro"></td>
                                                    <td v-text="movimientos_cheques_terceros.total"></td>
                                                    <template v-if="tipoAccionChequesTerceros == 1">
                                                        <td>
                                                            <button type="button" class="btn btn-danger btn-sm" @click="dropMovimientoChequeTercero(index)" title="Elimina registro">
                                                                <i class="cil-trash"></i>
                                                            </button> &nbsp;
                                                        </td>
                                                    </template>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" @click="cerrarModal('nuevo_movimiento_cheques_terceros_grilla')">
                            <i class="cil-x"></i>&nbsp;Cerrar
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <!--NUEVO MOVIMIENTO DE CHEQUES DE TERCEROS-->
        <div class="modal fade" tabindex="-1" :class="{'mostrar' : modalChequesTerceros==2}" role="dialog" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true">
            <div class="modal-dialog" role="document" style="max-width: 90%; top: 25px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title w-100 text-center position-absolute" v-text="tituloModalChequesTerceros"></h4>
                        <button type="button" class="close" @click="cerrarModal('nuevo_movimiento_cheques_terceros')" aria-label="Close" style="color: rgb(255, 255, 255);">
                            <span aria-hidden="true"><i class="cil-x"></i></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div v-show="error" class="alert alert-danger">
                            <ul>
                                <div v-for="error in errors" :key="error" v-text="error"></div>
                            </ul>
                        </div>

                        <form action="" method="post" enctype="multipart/form-data" class="form-horizontal" name="formNuevoMovimientoCheques">
                            <div class="form-group row">
                                <label class="col-md-1 form-control-label">Bancos</label>
                                <div class="col-md-7">
                                    <v-select
                                        :components = "{OpenIndicator, Deselect}"
                                        @search = "selectBancos"
                                        label = "banco"
                                        :options = "arrayBancos"
                                        :filterable = "false"
                                        placeholder = "Buscar Bancos"
                                        @input = "getDatosBanco"
                                        :autoscroll = "true"
                                        v-model = "banco_cheque_tercero"> 
                                        <div slot="no-options">Lo sentimos, no hay opciones de coincidencia.</div>
                                    </v-select>
                                </div>
                            </div>
                            <template v-if="id_banco_cheque_tercero > 0">
                                <div class="form-group row">
                                    <label class="col-md-1 form-control-label">Sucursal</label>
                                    <div class="col-md-7">
                                        <v-select
                                            :components = "{OpenIndicator, Deselect}"
                                            @search = "selectBancosSucursal"
                                            label = "sucursal"
                                            :options = "arrayBancosSucursales"
                                            :filterable = "false"
                                            placeholder = "Buscar Sucursales"
                                            @input = "getDatosBancoSucursal"
                                            :autoscroll = "true"
                                            v-model = "banco_sucursal_cheque_tercero"> 
                                            <div slot="no-options">Lo sentimos, no hay opciones de coincidencia.</div>
                                        </v-select>
                                    </div>
                                </div>

                                <template v-if="id_banco_sucursal_cheque_tercero > 0">
                                    <hr>
                                    <div class="form-group row">
                                        <label class="col-md-1 form-control-label">Fecha Emision</label>
                                        <div class="col-md-3">
                                            <date-picker 
                                                input-class="form-control" 
                                                v-model="fecha_cheque_tercero" 
                                                valueType = "format"
                  				                :formatter="momentFormat">
                                            </date-picker>
                                        </div>
                                        <div class="col-md-1"></div>
                                        <label class="col-md-1 form-control-label">Fecha Cobro</label>
                                        <div class="col-md-3">
                                            <date-picker 
                                                input-class="form-control" 
                                                v-model="fecha_cobro_cheque_tercero" 
                                                valueType = "format"
                  				                :formatter="momentFormat">
                                            </date-picker>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="form-group row">
                                        <label class="col-md-1 form-control-label">ECHEQ</label>
                                        <div class="col-md-1">
                                            <select class="form-control" v-model="echeq_cheque_tercero">
                                                <option value="1">SI</option>
                                                <option value="2">NO</option>
                                            </select>
                                        </div>

                                        <template v-if="echeq_cheque_tercero == 1">
                                            <div class="col-md-1"></div>
                                            <label class="col-md-1 form-control-label">Identificador</label>
                                            <div class="col-md-5">
                                                <input type="text" v-model="echeq_numero_cheque_tercero" class="form-control"> 
                                            </div>
                                        </template>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-1 form-control-label">Titular</label>
                                        <div class="col-md-9">
                                            <input type="text" v-model="titular_cheque_tercero" class="form-control" placeholder="Titular del cheque" maxlength="40">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-1 form-control-label">CUIT Titular</label>
                                        <div class="col-md-4">
                                            <input type="text" v-model="cuit_titular_cheque_tercero" class="form-control" placeholder="CUIT" maxlength="11">
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="form-group row">
                                        <label class="col-md-1 form-control-label">Numero</label>
                                        <div class="col-md-3">
                                            <input type="number" v-model="numero_cheque_tercero" class="form-control" min="1" max="99999999">
                                        </div>
                                        <div class="col-md-1"></div>
                                        <label class="col-md-1 form-control-label">Nº de cuenta</label>
                                        <div class="col-md-5">
                                            <input type="text" v-model="numero_cuenta_cheque_tercero" class="form-control"  maxlength="40">
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="form-group row">
                                        <label class="col-md-1 form-control-label">Importe</label>
                                        <div class="col-md-2">
                                            <input type="number" v-model="total_cheque_tercero" class="form-control">
                                        </div>
                                    </div>
                                </template>
                            </template>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" @click="insertMovimientoChequeTercero()">
                            <i class="cil-check-alt"></i>&nbsp;Guardar
                        </button>
                        <button type="button" class="btn btn-danger" @click="cerrarModal('nuevo_movimiento_cheques_terceros')">
                            <i class="cil-x"></i>&nbsp;Cerrar
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
    </main>
</template>

<script>
    import DatePicker from 'vue2-datepicker';
    import 'vue2-datepicker/index.css';
    import 'vue2-datepicker/locale/es';

    import vSelect from 'vue-select';
    import 'vue-select/dist/vue-select.css';

    import Moment from "moment";
    export default {
        props : ['ruta'],
        data (){
            return {

                // Declara todas la Variables GENERALES
                arrayCampos : [],
                modal : 0,
                tituloModal : '',
                tipoAccion : 0,
                error : 0,
                errors : [],

                //Paginacion GENERAL
                pagination : {
                    'total' : 0,
                    'current_page' : 0,
                    'per_page' : 0,
                    'last_page' : 0,
                    'first_item' : 0,
                    'last_item' : 0,
                },
                offset : 3,

                //Busquda GENERAL
                busqueda : '',

                // Variables de Consulta Prestaciones
                modalConsultaPrestacion : 0,
                tituloModalConsultaPrestacion : '',

                // Variables para editar un abono
                modal_edita : 0,
                tituloModal_edita : '',
                id_obra_social_edita : 0,
                obra_social_edita : '',
                id_obra_social_prestacion_edita : 0,
                obra_social_prestacion_edita : '',
                tipoAccion_edita : 0,
                tipo_edita : 0,
                cantidad_edita : 0,
                tipo_vencimiento_edita : 0,
                fecha_vencimiento_edita : '',
                id_prestaciones_edita : 0,
                observacion_edita : '',
                seleccionarEdita : true,
                orden_medica_edita : 0,
                orden_medica_fecha_edita : '',
                autorizado_edita : 0,
                autorizado_fecha_edita : '',
                tipo_facturacion_edita : 0,
                pago_edita : 0,
                pago_fecha_edita : '',
                autorizado_token_edita : '',
                autorizado_sesiones_edita : 0,

                // Variables exclusivas parametros
                id_obra_social_particular : 0,
                id_tipo_comprobantes_caja_abonos : 0,
                id_tipo_comprobantes_ventas_facturas : 0,
                imputacion_iva_ventas_facturas: 0,
                id_tipo_comprobantes_tarjetas_ingreso : 0,
                tipo_forma_pago : 0,
                descuentos_prestaciones : 0,
                descuentos_generales : 0,
                id_condicion_iva_cf : 0,
                id_condicion_iva_ri : 0,
                facturacion_electronica : 0,
                facturacion_electronica_limite_cf : 0,
                informacion_detallada_abonos_lineas : 0,

                // Campos exclusivas del COMPONENTE )
                id : 0,
                id_linea : 0,
                fecha : '',
                id_paciente : 0,
                paciente : '',
                paciente_suma: '',
                dni : 0,
                id_condicion_iva_empresa : 0,
                cuit : '', 
                total_sin_descuento : 0,
                descuento_recargo : 0,
                tipo_descuento : 0,
				descuento : 0,
				total : 0,
                numero : 0,
				observacion : '',
                detalle_movimiento_caja : '',

                id_especialidad_linea : 0,
                id_medico_linea : 0,
				id_obra_social_linea : 0,
				nro_afiliado_linea : '',
				nro_plan_linea : '',
				id_prestacion_linea : 0,
				cantidad_linea : 0,
				coseguro_linea : 0,
                tipo_descuento_linea : 0,
				descuento_linea : 0,
				tipo_vencimiento_linea : 0,
				fecha_vencimiento_linea : '',
                total_linea : 0,
                observacion_linea : '',
                orden_medica_linea : 0,
                orden_medica_fecha_linea : '',
                autorizado_linea : 0,
                autorizado_fecha_linea : '', 
                tipo_facturacion_linea : 0,
                pago_linea : 0,
                pago_fecha_linea : '',
                autorizado_token_linea : '',
                autorizado_sesiones_linea : 0,

                desde_fecha : '',
                hasta_fecha : '',

                // Copia Atenda
                id_especialidad_copia : 0,
                id_medico_copia : 0,
                desdeFechaOrigenCopia : '',
                hastaFechaOrigenCopia : '',
                fechaAbonoCopia : '', 
                tipoVencimientoCopia : 0,
                fechaVencimientoCopia : '',
                seleccionarCopia : true,

                // Array exclusivos del COMPONENTE
                arrayPacientes : [],
                arrayPacientesACargo : [],
                arrayEspecialidades : [],
                arrayMedicos : [],
                arrayAbonosLineas : [],
                arrayObraSocial : [],
                arrayPrestaciones : [],
                arrayPrestacionesParticular : [],
                arrayTurnosEdita : [],
                arrayCondicionIVA : [],
                arrayMovimientoCajaLineas : [],
                arrayAbonosCopia : [],

                //////////////////////////////////////
                // VARIALBES DE MOVIMIENTOS DE CAJA //
                //////////////////////////////////////
                modalTarjetas : 0,
                tituloModalTarjetas : '',
                tipoAccionTarjetas : 0,

                modalBancosPropios : 0,
                tituloModalBancosPropios : '',
                tipoAccionBancosPropios : 0,

                modalChequesTerceros : 0,
                tituloModalChequesTerceros : '',
                tipoAccionChequesTerceros : 0,

                tipo_movimiento_caja: 0,
                id_tipo_comprobante_caja: 0,
                id_empresa_facturacion_caja: 0,
                id_condicion_iva_empresa_facturacion_caja : 0,
                cuit_empresa_facturacion_caja : '',
                tipo_actividad_empresa_facturacion_caja : 0,
                letra_caja: '',
                sucursal_caja : 0,
                tipo_documento_afip_caja : 0,
			    cuit_caja : '',
                tipo_numeracion_caja : 0,
                id_tipo_comprobante_afip_caja: 0,
                numero_caja : 0,
                isDisableNumero_Caja : false,
                condicion_caja : 0,
                efectivo_caja : 0,
                tarjetas_caja : 0,
                bancos_caja : 0,
                cheques_caja : 0,
                otros_caja : 0,
                entrega_caja : 0,
                efectivo_efectivo_caja : 0,
                efectivo_tarjeta_caja : 0,
                efectivo_bancos_caja : 0,
                efectivo_cheques_caja : 0,
                efectivo_otros_caja : 0,
                descripcion_linea_caja: '',
                id_tasa_iva_caja: 0,
                iva_tasa_caja: 0,
                iva_descripcion_caja: '',
                iva_caja: 0,
                gravado_caja: 0,
                exento_caja: 0,

                // Campos exclusivas del COMPONENTE (Tabla Tarjetas)
                id_tarjeta_credito : 0,
                id_id_tarjeta_credito : 0,
                sucursal_tarjeta_credito : 0,
                numero_tarjeta_credito : 0,
                tipo_numeracion_tarjeta_credito : 0,
                lote_tarjeta_credito : 0,
                cupon_tarjeta_credito : 0,
                cuotas_tarjeta_credito : 0,
                total_tarjeta_credito : 0,
                isDisableNumero_tarjeta_credito : false,

                // Campos exclusivas del COMPONENTE (Bancos propios)
                id_banco_propio : 0,
                id_id_banco_propio : 0,
                id_tipo_comprobante_banco_propio : 0,
                sucursal_banco_propio : 0,
                numero_banco_propio : 0,
                tipo_numeracion_banco_propio : 0,
                total_banco_propio : 0,
                isDisableNumero_bancos_propios : false,

                // Campos exclusivas del COMPONENTE (Cheques de tercero)
                id_cheque_tercero : 0,
                id_banco_cheque_tercero : 0,
                banco_cheque_tercero : '',
                numero_banco_cheque_tercero : 0,
                descripcion_banco_cheque_tercero : '',
                id_banco_sucursal_cheque_tercero : 0,
                banco_sucursal_cheque_tercero : '',
                numero_banco_sucursal_cheque_tercero : 0,
                descripcion_banco_sucursal_cheque_tercero : '',
                fecha_cheque_tercero : '',
                fecha_cobro_cheque_tercero : '',
                echeq_cheque_tercero : 0,
                echeq_numero_cheque_tercero : '',
                titular_cheque_tercero : '',
                cuit_titular_cheque_tercero: '',
                numero_cheque_tercero : '',
                numero_cuenta_cheque_tercero : '',
                total_cheque_tercero : 0,

                arrayEmpresaFacturacion: [],
                arrayTasaIVA: [], 
                arrayIVAVentas: [],

                arrayTarjetas : [],
                arrayMovimientos_Tajetas : [],

                arrayBancos_Propios : [],
                arrayTipoComprobantes_Bancos : [],
                arrayMovimientos_Bancos_Propios : [],

                arrayBancos : [],
                arrayBancosSucursales : [],
                arrayMovimientos_Cheques_Terceros : [],

                // Use moment.js instead of the default
                momentFormat: {
                    //[optional] Date to String
                    stringify: (date) => {
                        return date ? Moment(date).format('DD/MM/YYYY') : ''
                    },
                    
                    //[optional]  String to Date
                    parse: (value) => {
                        return value ? Moment(value, 'DD/MM/YYYY').toDate() : ''
                    }
		        },

                momentFormatImpresion: {
                    //[optional] Date to String
                    stringify: (date) => {
                        return date ? Moment(date).format('DD-MM-YYYY') : ''
                    },
                    
                    //[optional]  String to Date
                    parse: (value) => {
                        return value ? Moment(value, 'DD-MM-YYYY').toDate() : ''
                    }
		        },

                // Setea caracteristica a los V-SELECT
                Deselect: {
                    render: createElement => createElement('span', '❌'),
                },
                OpenIndicator: {
                    render: createElement => createElement('span', '🔽'),
                }
            }
        },
        components:{
            vSelect,
            DatePicker
        },
        computed:{
            isActived: function(){
                return this.pagination.current_page;
            },
            pagesNumber: function(){
                if(!this.pagination.last_item){
                    return[];
                }

                // Primera Pagina
                var first_page = this.pagination.current_page - this.offset;
                if(first_page < 1) {
                    first_page = 1;
                }

                // Ultima Pagina
                var last_page = first_page + (this.offset * 2);
                if(last_page >= this.pagination.last_page) {
                    last_page = this.pagination.last_page;
                }

                var pagesArray = [];
                while(first_page <= last_page){
                    pagesArray.push(first_page);
                    first_page++;
                }
                return pagesArray;
            }
        },
        methods : {
            listarCampos (page, busqueda){
                let me = this;
                var url = this.ruta + '/abonos?page='+page+'&busqueda='+busqueda;

                axios.get(url).then(function (response) {
                    me.arrayCampos = response.data.table.data;
                    me.pagination = response.data.pagination;
                })
                    .catch(function (error) {
                    console.log(error);
                });
            },
            cambiarPagina(page, busqueda){
                let me = this;

                // Actualiza la pagina actual
                me.pagination.current_page = page;

                me.listarCampos(page, busqueda);
            },
            insertCampos(){
                this.error = 0;
                this.errors = [];

                if (this.tipo_forma_pago == 1){
                    this.efectivo_caja = (parseFloat(this.efectivo_efectivo_caja) + parseFloat(this.efectivo_tarjeta_caja) + parseFloat(this.efectivo_bancos_caja) + parseFloat(this.efectivo_cheques_caja) + parseFloat(this.efectivo_otros_caja)).toFixed(2);
                }

                let me = this;
                if (me.arrayAbonosLineas.length > 0) {

                    if (me.arrayAbonosLineas.length>1 && this.condicion_caja==3){
                        // Este control se hace para poder realizar calculo de deudas por sesiones consumidas (Si es Contado con entrega no es posible realizar el calculo)
                        swal.fire({
                            target: document.getElementById("modalInsertAbono"),
                            title: "Error!",
                            text: "Cuando el abono contiene mas de una prestacion, la opción 'Contado con entrega' no es valida!!!",
                            icon: "error",
                        });
                        this.condicion_caja=2
                    } else {
                        // Determino si lo dejo pasar como DNI 99 o no
                        if (this.tipo_movimiento_caja == 2 && this.facturacion_electronica == 1){
                            if (this.tipo_documento_afip_caja == 96 && this.cuit_caja.length < 8 && parseFloat(this.total) <= parseFloat(this.facturacion_electronica_limite_cf)){
                                this.tipo_documento_afip_caja = 99;
                                this.cuit_caja= '';
                            }
                        }

                        axios.post(this.ruta + '/abonos/store',{
                            'id': 0,
                            'id_paciente': this.id_paciente,
                            'paciente': this.paciente,
                            'fecha': this.fecha,
                            'numero' : this.numero,
                            'total_sin_descuento' : this.total_sin_descuento,
                            'descuento_recargo' : this.descuento_recargo,
                            'tipo_descuento' : this.tipo_descuento,
                            'descuento' : this.descuento,
                            'total': this.total,
                            'observacion': this.observacion,
                            'lineas' : this.arrayAbonosLineas,
                            'tipo_movimiento_caja': this.tipo_movimiento_caja,
                            'id_tipo_comprobante_caja' : this.id_tipo_comprobante_caja,
                            'id_tipo_comprobante_afip_caja' : this.id_tipo_comprobante_afip_caja,
                            'id_empresa_facturacion_caja': this.id_empresa_facturacion_caja,
                            'letra_caja': this.letra_caja,
                            'tipo_documento_afip_caja': this.tipo_documento_afip_caja,
				            'cuit_caja': this.cuit_caja,
                            'sucursal_caja' : this.sucursal_caja,
                            'tipo_numeracion_caja' : this.tipo_numeracion_caja,
                            'numero_caja' : this.numero_caja,
                            'descripcion_linea_caja': this.descripcion_linea_caja,
                            'iva_tasa_caja': this.iva_tasa_caja,
                            'iva_descripcion_caja': this.iva_descripcion_caja,
                            'iva_caja': this.iva_caja,
                            'gravado_caja': this.gravado_caja,
                            'exento_caja': this.exento_caja,
                            'tipo_forma_pago': this.tipo_forma_pago,
                            'condicion_caja' : this.condicion_caja,
                            'efectivo_caja' : this.efectivo_caja,
                            'tarjetas_caja' : this.tarjetas_caja,
                            'bancos_caja' : this.bancos_caja,
                            'cheques_caja' : this.cheques_caja,
                            'otros_caja' : this.otros_caja,
                            'entrega_caja' : this.entrega_caja,
                            'efectivo_efectivo_caja' : this.efectivo_efectivo_caja,
                            'efectivo_tarjeta_caja' : this.efectivo_tarjeta_caja,
                            'efectivo_bancos_caja' : this.efectivo_bancos_caja,
                            'efectivo_cheques_caja' : this.efectivo_cheques_caja,
                            'efectivo_otros_caja' : this.efectivo_otros_caja,
                            'saldo_caja' : 0,
                            'movimientos_tarjetas' : this.arrayMovimientos_Tajetas,
                            'movimientos_bancos_propios' : this.arrayMovimientos_Bancos_Propios,
                            'movimientos_cheques_terceros' : this.arrayMovimientos_Cheques_Terceros
                        }).then(function (response){
                            if (me.total > 0){
                                if (me.tipo_movimiento_caja == 2 && me.facturacion_electronica == 1){
						            me.obtenerCAE(response.data.id_venta, me.id_empresa_facturacion_caja, me.letra_caja, me.cuit_empresa_facturacion_caja, me.tipo_actividad_empresa_facturacion_caja, me.fecha, me.id_tipo_comprobante_caja, me.id_tipo_comprobante_afip_caja, me.sucursal_caja, me.tipo_documento_afip_caja, me.cuit_caja, me.total, me.gravado_caja, me.exento_caja, me.iva_caja);
					            } else {
                                    var wRetIdAbono = response.data.id;

                                    // Consulta si debe imprimir
                                    var url = me.ruta + "/sucursales/get?id_tipo_comprobante="+me.id_tipo_comprobantes_caja_abonos+"&letra=&sucursal="+me.sucursal_caja;
                                    axios.get(url).then(function (response) {
                                        if (response.data.get.length != 0 && response.data.get[0]['imprime'] == 1){
                                            window.open(me.ruta + '/abonos/imprime_recibo/'+wRetIdAbono, '_blank')
                                        } 
                                    }).catch(function (error) {
                                        console.log(error);
                                        //alert(error);
                                    });
					            }
                            }

                            me.cerrarModal('pacientes');
                            me.listarCampos(1, me.busqueda);

                        }).catch(function (error) {
                            me.error = 1;
                            me.errors = error.response.data.errors;
                            //console.log(error);
                        });
                    }
                } else {
                    swal.fire({
                        target: document.getElementById("modalInsertAbono"),
                        title: "Error!",
                        text: "No posee ninguna prestación cargada!!!",
                        icon: "error",
                    });
                }
            },
            editaCantidades(){
                this.error = 0;
                this.errors = [];

                let me = this;
                axios.post(this.ruta + '/abonos/edita_sesiones',{
                    'numero_abono' : this.numero,
                    'id_pacientes_abonos_lineas': this.id_linea,
                    'obra_social' : this.obra_social_edita,
                    'obra_social_prestacion' : this.obra_social_prestacion_edita,
                    'tipo': this.tipo_edita,
                    'cantidad': this.cantidad_edita,
                    'observacion': this.observacion_edita
                }).then(function (response){
                    me.lineasAbonos();
                    me.cerrarModal('edita_abono');
                }).catch(function (error) {
                    me.error = 1;
                    me.errors = error.response.data.errors;
                    //console.log(error);
                });
            },
            editaLineas(){
                this.error = 0;
                this.errors = [];

                let me = this;
                axios.post(this.ruta + '/abonos/edita_lineas',{
                    'id': this.id_linea,
                    'fecha_vencimiento': this.fecha_vencimiento_edita
                }).then(function (response){
                    me.lineasAbonos();
                    me.cerrarModal('edita_abono');
                }).catch(function (error) {
                    me.error = 1;
                    me.errors = error.response.data.errors;
                    //console.log(error);
                });
            },
            deleteCampos(id, numero){
                swal.fire({
                    title: 'Esta Seguro de Eliminar el registro seleccionado?',
                    //text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Si, Aceptar!',
                    cancelButtonText: 'No, cancelar!',
                    customClass: {
                        confirmButton: 'btn btn-success',
                        cancelButton: 'btn btn-danger'
                    },
                    buttonsStyling: false,
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        let me = this;

                        axios.put(this.ruta + '/abonos/destroy/',{
                            'id': id,
                            'numero': numero
                        }).then(function (response){
                            swal.fire(
                               'Eliminado!',
                                'El registro Seleccionada fue Eliminado con EXITO.',
                                'success'
                            )
                            me.listarCampos(1, me.busqueda);
                        }).catch(function (error) {
                            swal.fire(
                                'Error!',
                                'Debido a un error no pudo eliminarse el Registro Seleccionado!',
                                'error'
                            )
                        });

                    } else if (result.dismiss === swal.DismissReason.cancel) {
                        // Mensaje para mostrar un mesnaje
                    }
                })
            },
            abrirModal(accion, data = []){
                let me = this;
                switch(accion){
                    case 'insert': {
                        // Variables
                        this.modal = 1;
                        this.tituloModal = 'Nuevo Abono';
                        this.tipoAccion = 1;

                        this.error = 0;
                        this.errors = [];

                        // Reinicia los campos
                        this.reiniciaVariblesLinea();

                        // Campos
                        this.fecha = Moment().format('DD/MM/YYYY');

                        // Obtiene el ultimo numero
                        var url = this.ruta + '/abonos/numero';
                        axios.get(url).then(function (response) {
                            me.numero = response.data.numero + 1;
                            //console.log(response);
                        }).catch(function (error) {
                            console.log(error);
                            //alert(error);
                        });

                        // MOVIMIENTOS DE CAJA
                        this.tipo_movimiento_caja = 1;
                        this.id_tipo_comprobante_caja = this.id_tipo_comprobantes_caja_abonos;
                        this.letra_caja = '';
                        this.tipo_documento_afip_caja = 0;
					    this.cuit_caja = '';
                        this.sucursal_caja = 1;
                        this.condicion_caja = 1;
                        this.descripcion_linea_caja = '';

                        this.id_tasa_iva_caja = 0;
                        this.iva_tasa_caja = 0;
                        this.iva_descripcion_caja = '';
                        this.iva_caja = 0;
                        this.gravado_caja = 0;
                        this.exento_caja = 0;

                        this.getSucursalCaja('movimientos_caja');

                         break;
                    }
                    case 'consulta': {
                        // Variables
                        this.modal = 2;
                        this.tituloModal = 'Consulta Abono';
                        this.tipoAccion = 2;

                        this.error = 0;
                        this.errors = [];

                        // Reinicia los campos
                        this.reiniciaVariblesLinea();

                        // Campos
                        this.id = data['id'];
                        this.id_paciente = data['id_paciente'];
                        this.paciente = data['paciente'];
                        this.dni = data['dni'];
                        this.fecha = data['fecha'];
                        this.total_sin_descuento = data['total_sin_descuento'];
                        this.descuento_recargo = data['descuento_recargo'];
                        this.tipo_descuento = data['tipo_descuento'];
				        this.descuento = data['descuento'];
                        this.total = data['total'];
                        this.observacion = data['observacion'];
                        this.numero = data['numero'];

                        this.lineasAbonos();

                        if (this.total > 0) {
                            this.getMovimientoCaja(this.id);
                            this.getMovimientoCajaLineas(this.id);
                        }

                        break;
                    }
                    case 'consulta_prestaciones': {
                        this.modalConsultaPrestacion = 1;
                        this.tituloModalConsultaPrestacion = 'Consulta prestación ';

                        if (data['especialidad'] != null){
                            this.tituloModalConsultaPrestacion = this.tituloModalConsultaPrestacion + data['especialidad'];
                        }

                        if (data['medico'] != null){
                            this.tituloModalConsultaPrestacion = this.tituloModalConsultaPrestacion + ' (' + data['medico'] + ')';
                        }

                        this.orden_medica_linea = data['orden_medica'];
                        this.orden_medica_fecha_linea = data['orden_medica_fecha'];
                        this.autorizado_linea = data['autorizado'];
                        this.autorizado_fecha_linea = data['autorizado_fecha'];
                        this.tipo_facturacion_linea = data['tipo_facturacion'];
                        this.pago_linea = data['pago'];
                        this.pago_fecha_linea = data['pago_fecha'];
                        this.autorizado_token_linea = data['autorizado_token'];
                        this.autorizado_sesiones_linea = data['autorizado_sesiones'];


                        break;
                    }   
                    case 'edita_abono': {
                        this.modal_edita = 1;
                        this.tituloModal_edita = 'Edita Abono';
                        this.tipoAccion_edita = 1;
                        this.tipo_edita = 1;
                        this.tipo_vencimiento_edita = data['tipo_vencimiento'];
                        this.fecha_vencimiento_edita = Moment(data['fecha_vencimiento']).format('DD/MM/YYYY');


                        this.id_linea = data['id']; 
                        this.id_obra_social_edita = data['id_obra_social']; 
                        this.obra_social_edita = data['obra_social']; 
                        this.id_obra_social_prestacion_edita = data['id_obra_social_prestaciones']; 
                        this.obra_social_prestacion_edita = data['obra_social_prestaciones']; 

                        // Orden Medica
                        this.orden_medica_edita = data['orden_medica']; 
                        if (this.orden_medica_edita == 1) {
                            this.orden_medica_fecha_edita = Moment(data['order_medica_fecha']).format('DD/MM/YYYY');    
                        } else {
                            this.orden_medica_fecha_edita = Moment().format('DD/MM/YYYY');
                        }
                        
                        // Autorizacion
                        this.autorizado_edita = data['autorizado'];
                        if (this.autorizado_edita == 1) {
                            this.autorizado_fecha_edita = Moment(data['autorizado_fecha']).format('DD/MM/YYYY');    
                        } else {
                            this.autorizado_fecha_edita = Moment().format('DD/MM/YYYY');
                        }

                        this.tipo_facturacion_edita = data['tipo_facturacion'];

                        // Pago
                        this.pago_edita = data['pago'];
                        if (this.pago_edita == 1) {
                            this.pago_fecha_edita = Moment(data['pago_fecha']).format('DD/MM/YYYY');    
                        } else {
                            this.pago_fecha_edita = Moment().format('DD/MM/YYYY');
                        }

                        this.autorizado_token_edita = data['autorizado_token'];
                        this.autorizado_sesiones_edita = data['autorizado_sesiones'];

                        this.desde_fecha = Moment().format('DD/MM/YYYY');
                        this.hasta_fecha = Moment().format('DD/MM/YYYY');

                        this.selectPrestacionesParticular();

                        break;
                    }
                    case 'copia': {
                        // Variables
                        this.modal = 4;
                        this.tituloModal = 'Copia Abono';

                        this.error = 0;
                        this.errors = [];

                        this.desdeFechaOrigenCopia = Moment().format('DD/MM/YYYY');
                        this.hastaFechaOrigenCopia = Moment().format('DD/MM/YYYY');
                        this.fechaAbonoCopia = Moment().format('DD/MM/YYYY');
                        this.tipoVencimientoCopia = 3;
                        this.fechaVencimientoCopia = Moment().format('DD/MM/YYYY');
                        this.seleccionarCopia = true;

                        break;
                    }   
                    case 'nuevo_movimiento_tarjetas_grilla': {
                        this.modalTarjetas = 1;
                        this.tituloModalTarjetas = 'NUEVO MOVIMIENTO DE TARJETA';
                        this.tipoAccionTarjetas = 1;

                        break;
                    }
                    case 'nuevo_movimiento_tarjetas': {
                        this.modalTarjetas = 2;

                        this.sucursal_tarjeta_credito = 1;
                        this.cuotas_tarjeta_credito = 1;

                        break;
                    }
                    case 'nuevo_movimiento_bancos_propios_grilla': {
                        this.modalBancosPropios = 1;
                        this.tituloModalBancosPropios = 'NUEVO MOVIMIENTO DE BANCOS PROPIOS';
                        this.tipoAccionBancosPropios = 1;

                        break;
                    }
                    case 'nuevo_movimiento_bancos_propios': {
                        this.modalBancosPropios = 2;

                        this.sucursal_banco_propio = 1;


                        break;
                    }
                    case 'nuevo_movimiento_cheques_terceros_grilla': {
                        this.modalChequesTerceros = 1;
                        this.tituloChequesTerceros = 'NUEVO MOVIMIENTO DE CHEQUES DE TERCEROS';
                        this.tipoAccionChequesTerceros = 1;
                        
                        break;
                    }
                    case 'nuevo_movimiento_cheques_terceros': {
                        this.modalChequesTerceros = 2;
                        this.echeq_cheque_tercero = 2;

                        this.fecha_cheque_tercero = Moment().format('DD/MM/YYYY');
                        this.fecha_cobro_cheque_tercero = Moment().format('DD/MM/YYYY');

                        break;
                    }
                }
            },
            cerrarModal(accion){
                let me = this;

                switch(accion){
                    case 'pacientes': {
                        // Variables
                        this.modal = 0;
                        this.tituloModal = '';
                        this.tipoAccion = 0;

                        // Rinicia los Campos
                        this.reiniciaVariblesLinea();

                        break;
                    }
                    case 'consulta_prestaciones': {
                        this.modalConsultaPrestacion = 0;
                        this.tituloModalConsultaPrestacion = '';

                        this.orden_medica_linea = 0;
                        this.orden_medica_fecha_linea = '';
                        this.autorizado_linea = 0;
                        this.autorizado_fecha_linea = '';
                        this.tipo_facturacion_linea = 0;
                        this.pago_linea = 0;
                        this.pago_fecha_linea = '';
                        this.autorizado_token_linea = '';
                        this.autorizado_sesiones_linea = 0;

                        break;
                    }
                    case 'copia': {
                        // Variables
                        this.modal = 0;
                        this.tituloModal = '';
                        this.tipoAccion = 0;

                        this.id_especialidad_copia = 0;
                        this.id_medico_copia = 0;
                        this.desdeFechaOrigenCopia = '';
                        this.hastaFechaOrigenCopia = '';
                        this.fechaAbonoCopia = '';
                        this.tipoVencimientoCopia = 0;
                        this.fechaVencimientoCopia = '';
                        this.seleccionarCopia = true;

                        this.arrayMedicos = [];
                        this.arrayAbonosCopia = [];

                        break;
                    }
                    case 'edita_abono': {
                        this.modal_edita = 0;
                        this.tituloModal_edita = '';
                        this.tipoAccion_edita = 0;
                        this.id_linea = 0;
                        this.id_obra_social_edita = 0;
                        this.obra_social_edita = '';
                        this.id_obra_social_prestacion_edita = 0;
                        this.obra_social_prestacion_edita = '';
                        this.tipo_edita = 0;
                        this.cantidad_edita = 0;
                        this.observacion_edita = '';
                        this.tipo_vencimiento_edita = 0;
                        this.fecha_vencimiento_edita = '';
                        this.id_prestaciones_edita = 0;
                        this.orden_medica_edita = 0;
                        this.orden_medica_fecha_edita = '';
                        this.autorizado_edita = 0;
                        this.autorizado_fecha_edita = '';
                        this.tipo_facturacion_edita = 0;
                        this.pago_edita = 0;
                        this.pago_fecha_edita = '';
                        this.autorizado_token_edita = '';
                        this.autorizado_sesiones_edita = 0;

                        this.desde_fecha = '';
                        this.hasta_fecha = '';

                        this.arrayPrestacionesParticular = [];
                        this.arrayTurnosEdita = [];

                        this.error = 0;
                        this.errors = [];

                        break;
                    }
                    case 'nuevo_movimiento_tarjetas_grilla': {
                        this.modalTarjetas = 0;
                        this.tituloModalTarjetas = '';
                        this.tipoAccionTarjetas = 0;

                        break;
                    }
                    case 'nuevo_movimiento_tarjetas': {
                        this.modalTarjetas = 1;
                        this.error = 0;
                        this.errors = [];

                        this.id_tarjeta_credito = 0;
                        this.id_id_tarjeta_credito = 0;
                        this.sucursal_tarjeta_credito = 0;
                        this.numero_tarjeta_credito = 0;
                        this.tipo_numeracion_tarjeta_credito = 0;
                        this.lote_tarjeta_credito = 0;
                        this.cupon_tarjeta_credito = 0;
                        this.cuotas_tarjeta_credito = 0;
                        this.total_tarjeta_credito = 0;
                        this.isDisableNumero_tarjeta_credito = false;

                        break;
                    }
                    case 'nuevo_movimiento_bancos_propios_grilla': {
                        this.modalBancosPropios = 0;
                        this.tituloModalBancosPropios = '';
                        this.tipoAccionBancosPropios = 0;

                        break;
                    }
                    case 'nuevo_movimiento_bancos_propios': {
                        this.modalBancosPropios = 1;
                        this.error = 0;
                        this.errors = [];

                        this.id_banco_propio = 0;
                        this.id_id_banco_propio = 0;
                        this.id_tipo_comprobante_banco_propio = 0;
                        this.sucursal_banco_propio = 0;
                        this.numero_tarjeta_credito = 0;
                        this.tipo_numeracion_banco_propio = 0;
                        this.total_banco_propio = 0;
                        this.isDisableNumero_bancos_propios = false;

                        break;
                    }
                    case 'nuevo_movimiento_cheques_terceros_grilla': {
                        this.modalChequesTerceros = 0;
                        this.tituloModalChequesTerceros = '';
                        this.tipoAccionChequesTerceros = 0;

                        break;
                    }
                    case 'nuevo_movimiento_cheques_terceros': {
                        this.modalChequesTerceros = 1;
                        this.error = 0;
                        this.errors = [];

                        this.id_cheque_tercero = 0;
                        this.id_banco_cheque_tercero = 0;
                        this.banco_cheque_tercero = '';
                        this.numero_banco_cheque_tercero = 0;
                        this.descripcion_banco_cheque_tercero = '';
                        this.id_banco_sucursal_cheque_tercero = 0;
                        this.banco_sucursal_cheque_tercero = '';
                        this.numero_banco_sucursal_cheque_tercero = 0;
                        this.descripcion_banco_sucursal_cheque_tercero = '';
                        this.fecha_cheque_tercero = '';
                        this.fecha_cobro_cheque_tercero = '';
                        this.echeq_cheque_tercero = 0;
                        this.echeq_numero_cheque_tercero = '';
                        this.titular_cheque_tercero = '';
                        this.cuit_titular_cheque_tercero = '';
                        this.numero_cheque_tercero = '';
                        this.numero_cuenta_cheque_tercero = '';
                        this.total_cheque_tercero = 0;
                        this.arrayBancos = [];
                        this.arrayBancosSucursales = [];

                        break;
                    }

                    this.error = 0;
                    this.errors = [];
                }
            },
            reiniciaVariblesLinea(){
            	this.id = 0;
                this.id_linea = 0;
            	this.fecha = '';
                this.id_paciente = 0;
                this.paciente = '';
                this.paciente_suma = '';
                this.dni = 0;
                this.id_condicion_iva_empresa = 0;
                this.cuit = '';

				this.total = 0;
                this.total_sin_descuento = 0;
                this.descuento_recargo = 0;
                this.tipo_descuento = 0;
				this.descuento = 0;
                this.numero = 0;
                this.observacion = '';
                this.detalle_movimiento_caja = '';

                this.id_especialidad_linea = 0;
                this.id_medico_linea = 0;
				this.id_obra_social_linea = 0;
				this.nro_afiliado_linea = '';
				this.nro_plan_linea = '';
				this.id_prestacion_linea = 0;
				this.cantidad_linea = 0;
				this.coseguro_linea = 0;
                this.tipo_descuento_linea = 0;
				this.descuento_linea = 0;
				this.tipo_vencimiento_linea = 0;
				this.fecha_vencimiento_linea = '';
				this.total_linea = 0;
				this.observacion_linea = '';
                this.orden_medica_linea = 0;
                this.orden_medica_fecha_linea = '';
                this.autorizado_linea = 0;
                this.autorizado_fecha_linea = ''; 
                this.tipo_facturacion_linea = 0;
                this.pago_linea = 0;
                this.pago_fecha_linea = '';
                this.autorizado_token_linea = '';
                this.autorizado_sesiones_linea = 0;
                
                        
                this.arrayPacientes = [];
                this.arrayPacientesACargo = [];
                this.arrayMedicos = [];
                this.arrayAbonosLineas = [];
                this.arrayObraSocial = [];
                this.arrayPrestaciones = [];
                this.arrayMovimientoCajaLineas = [];

                // VARIALBES DE MOVIMIENTOS DE CAJA
                this.tipo_movimiento_caja = 0;
                this.id_tipo_comprobante_caja = 0;
                this.id_empresa_facturacion_caja = 0;
                this.id_condicion_iva_empresa_facturacion_caja = 0;
                this.cuit_empresa_facturacion_caja = '';
                this.tipo_actividad_empresa_facturacion_caja = 0;
                this.letra_caja = '';
                this.tipo_documento_afip_caja = 0;
				this.cuit_caja = '';
                this.sucursal_caja = 0;
                this.tipo_numeracion_caja = 0;
                this.id_tipo_comprobante_afip_caja = 0;
                this.numero_caja = 0;
                this.isDisableNumero_Caja = false;
                this.condicion_caja = 0;
                this.efectivo_caja = 0;
                this.tarjetas_caja = 0;
                this.bancos_caja = 0;
                this.cheques_caja = 0;
                this.otros_caja = 0;
                this.entrega_caja = 0;
                this.efectivo_efectivo_caja = 0;
                this.efectivo_tarjeta_caja = 0;
                this.efectivo_bancos_caja = 0;
                this.efectivo_cheques_caja = 0;
                this.efectivo_otros_caja = 0;
                this.descripcion_linea_caja = '';
                this.id_tasa_iva_caja = 0;
                this.iva_tasa_caja = 0;
                this.iva_descripcion_caja = '';
                this.iva_caja = 0;
                this.gravado_caja = 0;
                this.exento_caja = 0;

                // Campos exclusivas del COMPONENTE (Tabla Tarjetas)
                this.id_tarjeta_credito = 0;
                this.id_id_tarjeta_credito = 0;
                this.sucursal_tarjeta_credito = 0;
                this.numero_tarjeta_credito = 0;
                this.tipo_numeracion_tarjeta_credito = 0;
                this.lote_tarjeta_credito = 0;
                this.cupon_tarjeta_credito = 0;
                this.cuotas_tarjeta_credito = 0;
                this.total_tarjeta_credito = 0;
                this.isDisableNumero_tarjeta_credito = false;
                this.arrayMovimientos_Tajetas = [];


                // Campos exclusivas del COMPONENTE (Bancos propios)
                this.id_banco_propio = 0;
                this.id_id_banco_propio = 0;
                this.id_tipo_comprobante_banco_propio = 0;
                this.sucursal_banco_propio = 0;
                this.numero_banco_propio = 0;
                this.tipo_numeracion_banco_propio = 0;
                this.total_banco_propio = 0;
                this.isDisableNumero_bancos_propios = false;
                this.arrayMovimientos_Bancos_Propios = [];

                // Campos exclusivas del COMPONENTE (Cheques de tercero)
                this.id_cheque_tercero = 0;
                this.id_banco_cheque_tercero = 0;
                this.banco_cheque_tercero = '';
                this.numero_banco_cheque_tercero = 0;
                this.descripcion_banco_cheque_tercero = '';
                this.id_banco_sucursal_cheque_tercero = 0;
                this.banco_sucursal_cheque_tercero = '';
                this.numero_banco_sucursal_cheque_tercero = 0;
                this.descripcion_banco_sucursal_cheque_tercero = '';
                this.fecha_cheque_tercero = '';
                this.fecha_cobro_cheque_tercero = '';
                this.echeq_cheque_tercero = 0;
                this.echeq_numero_cheque_tercero = '';
                this.titular_cheque_tercero = '';
                this.cuit_titular_cheque_tercero = '';
                this.numero_cheque_tercero = '';
                this.numero_cuenta_cheque_tercero = '';
                this.total_cheque_tercero = 0;
                this.arrayBancos = [];
                this.arrayBancosSucursales = [];
                this.arrayMovimientos_Cheques_Terceros = [];
            },
            selectPacientes(search, loading){
                if (search.length) {
                    let me = this;
                    loading(true)
                    me.arrayPacientes = [];

                    var url = this.ruta + '/pacientes/select?filtro='+search;
                    axios.get(url).then(function (response) {
                        let respuesta = response.data;
                        q: search
                        me.arrayPacientes = respuesta.pacientes;
                        loading(false)
                        //console.log(response);
                    })
                        .catch(function (error) {
                            console.log(error);
                            //alert(error);
                    });
                }
            },
            getDatosPaciente(val1){
                let me = this;
                me.loading = true;

                this.arrayMedicos = [];
                this.arrayAbonosLineas = [];
                this.arrayObraSocial = [];
                this.arrayPrestaciones = [];
                this.arrayPacientesACargo = [];

                me.id_paciente = 0;
                me.dni = 0;
                me.paciente = '';
                me.paciente_suma = '';
                me.id_condicion_iva_empresa = 0;
                me.cuit = '';
				me.total = 0;
                me.total_sin_descuento = 0;
                me.descuento_recargo = 1;
                me.tipo_descuento = 1;
				me.descuento = 0;
                me.observacion = '';

                me.id_especialidad_linea = 0;
                me.id_medico_linea = 0;
				me.id_obra_social_linea = 0;
				me.nro_afiliado_linea = '';
				me.nro_plan_linea = '';
				me.id_prestacion_linea = 0;
				me.cantidad_linea = 0;
				me.coseguro_linea = 0;
                me.tipo_descuento_linea = 1;
				me.descuento_linea = 0;
				me.tipo_vencimiento_linea = 1;
				me.fecha_vencimiento_linea = Moment().format('DD/MM/YYYY');
				me.total_linea = 0;
				me.observacion_linea = '';
                me.orden_medica_linea = 1;
                me.orden_medica_fecha_linea = Moment().format('DD/MM/YYYY');
                me.autorizado_linea = 1;
                me.autorizado_fecha_linea = Moment().format('DD/MM/YYYY'); 
                me.tipo_facturacion_linea = 1;
                me.pago_linea = 1;
                me.pago_fecha_linea = Moment().format('DD/MM/YYYY');
                me.autorizado_token_linea = '';
                me.autorizado_sesiones_linea = 0;

                // CONTROLA 
                if (val1 != null) {
                    me.id_paciente = val1.id;
                    me.dni = val1.dni;
                    me.paciente = val1.paciente;
                    me.id_condicion_iva_empresa = val1.id_condicion_iva_empresa;
                    me.cuit = val1.cuit;
                    me.id_obra_social_linea = val1.id_obra_social_1;
                    me.nro_afiliado_linea = val1.nro_afiliado_1;
                    me.nro_plan_linea = val1.nro_plan_1;

                    // Obtiene la obra social y agrega si es neceserio la obra social particuloar
                    if (val1.id_obra_social_1 == val1.id_obra_social_2 && val1.id_obra_social_1 == me.id_obra_social_particular) {
                        // Misma Obra Social y es Particular
                        me.arrayObraSocial.push({
                            id: val1.id_obra_social_1, 
                            descripcion: val1.obra_social_descripcion_1, 
                            nro_afiliado: val1.nro_afiliado_1, 
                            nro_plan: val1.nro_plan_1
                        });
                    } else if ((val1.id_obra_social_1 != val1.id_obra_social_2) && (val1.id_obra_social_1 == me.id_obra_social_particular || val1.id_obra_social_2 == me.id_obra_social_particular)) {
                        // Distinta Obra Social pero una es particular 
                        me.arrayObraSocial.push({
                            id: val1.id_obra_social_1, 
                            descripcion: val1.obra_social_descripcion_1, 
                            nro_afiliado: val1.nro_afiliado_1, 
                            nro_plan: val1.nro_plan_1
                        },{
                            id: val1.id_obra_social_2, 
                            descripcion: val1.obra_social_descripcion_2, 
                            nro_afiliado: val1.nro_afiliado_2, 
                            nro_plan: val1.nro_plan_2});

                    } else {
                        // Distinta Obra Social y ninguna es Particular
                        me.arrayObraSocial.push({
                            id: val1.id_obra_social_1, 
                            descripcion: val1.obra_social_descripcion_1, 
                            nro_afiliado: val1.nro_afiliado_1, 
                            nro_plan: val1.nro_plan_1
                        },{
                            id: val1.id_obra_social_2, 
                            descripcion: val1.obra_social_descripcion_2, 
                            nro_afiliado: val1.nro_afiliado_2, 
                            nro_plan: val1.nro_plan_2
                        },{
                            id: me.id_obra_social_particular, 
                            descripcion: 'PARTICULAR', 
                            nro_afiliado: '', 
                            nro_plan: ''
                        });
                    }

                    // Pacientes a cargo
                    if (val1.id_paciente_suma != 0) {
                        // Paciente Suma
                        var url = this.ruta + '/pacientes/get_paciente_suma?id_paciente='+val1.id_paciente_suma;
                        axios.get(url).then(function (response) {
                            me.paciente_suma = response.data.paciente[0].paciente;
                            //console.log(response);
                        }).catch(function (error) {
                            console.log(error);
                            //alert(error);
                        });
                    } else  {
                        // Pacientes a Cargo
                        var url = this.ruta + '/pacientes/get_pacientes_a_cargo?id_paciente='+me.id_paciente;
                        axios.get(url).then(function (response) {
                            me.arrayPacientesACargo = response.data.paciente;
                            //console.log(response);
                        }).catch(function (error) {
                            console.log(error);
                                //alert(error);
                        });
                    }
                    
                    if (me.id_obra_social_linea != null){
                        me.selectPrestaciones();
                    }
                }
            },
            selectEspecialidades(){
                let me = this;
                this.arrayEspecialidades = [];

                var url = this.ruta + '/especialidades/select';

                axios.get(url).then(function (response) {
                    me.arrayEspecialidades = response.data.select;
                    //console.log(response);
                })
                    .catch(function (error) {
                        console.log(error);
                        //alert(error);
                });
            },
            selectMedicos(par){
                let me = this;
                this.arrayMedicos = [];

                if (par==1) {
                    var wid_especialidad = this.id_especialidad_linea;
                } else {
                    var wid_especialidad = this.id_especialidad_copia;
                }

                var url = this.ruta + '/medicos/select_e?id_especialidad='+wid_especialidad
                axios.get(url).then(function (response) {
                    me.arrayMedicos = response.data.select;

                    if (par==1) {
                        me.id_medico_linea = 0;
                    } else {
                        me.id_medico_copia = 0;

                        me.changeMedico();
                    }

                    //console.log(response);
                }).catch(function (error) {
                    console.log(error);
                    //alert(error);
                });
            },
            changeMedico(){
                this.arrayAbonosCopia = [];
            },
            cambiaObraSocial(){
                let me = this;
                
                me.nro_afiliado_linea = me.arrayObraSocial[document.formLineasAbonos.selectIdOSocial.selectedIndex-1].nro_afiliado;
                me.nro_plan_linea = me.arrayObraSocial[document.formLineasAbonos.selectIdOSocial.selectedIndex-1].nro_plan;

                me.selectPrestaciones();
            },
            selectPrestaciones(){
                let me = this;
                this.arrayPrestaciones = [];

                me.id_prestacion_linea = 0;
				me.cantidad_linea = 0;
				me.coseguro_linea = 0;
                me.tipo_descuento_linea = 1;
				me.descuento_linea = 0;
				me.tipo_vencimiento_linea = 1;
				me.fecha_vencimiento_linea = Moment().format('DD/MM/YYYY');
				me.total_linea = 0;
				me.observacion_linea = '';
                me.orden_medica_linea = 1;
                me.orden_medica_fecha_linea = Moment().format('DD/MM/YYYY');
                me.autorizado_linea = 1;
                me.autorizado_fecha_linea = Moment().format('DD/MM/YYYY'); 
                me.tipo_facturacion_linea = 1;
                me.pago_linea = 1;
                me.pago_fecha_linea = Moment().format('DD/MM/YYYY');
                me.autorizado_token_linea = '';
                me.autorizado_sesiones_linea = 0;

                var url = this.ruta + '/obra_social_prestaciones/select?id_obra_social='+this.id_obra_social_linea+"&tipo=2";
                axios.get(url).then(function (response) {
                    me.arrayPrestaciones = response.data.select;

                    if (me.arrayPrestaciones.length > 0) {
                        me.id_prestacion_linea = me.arrayPrestaciones[0].id;
                        me.coseguro_linea = me.arrayPrestaciones[0].coseguro;
                        me.cantidad_linea = me.arrayPrestaciones[0].cantidad_sesiones_abono;
                        me.total_linea = me.arrayPrestaciones[0].total_abono;
                    }
                    //console.log(response);
                })
                    .catch(function (error) {
                        console.log(error);
                        //alert(error);
                });
            },
            cambiaPrestaciones(){
                let me = this;
                
                me.coseguro_linea = me.arrayPrestaciones[document.formLineasAbonos.selectIdPrestaciones.selectedIndex-1].coseguro;
                me.cantidad_linea = me.arrayPrestaciones[document.formLineasAbonos.selectIdPrestaciones.selectedIndex-1].cantidad_sesiones_abono;
                me.total_linea = me.arrayPrestaciones[document.formLineasAbonos.selectIdPrestaciones.selectedIndex-1].total_abono;
                me.calculoLinea();
            },
            calculoLinea(){
                if (this.descuento_linea != 0){

                    var wSubTotal = (this.cantidad_linea * this.coseguro_linea).toFixed(2);

                    if (wSubTotal>0 && this.descuento_linea>0) {
                        if (this.tipo_descuento_linea == 1) {
                            var wDescuento = (this.descuento_linea*wSubTotal/100).toFixed(2);
                        } else {
                            var wDescuento = this.descuento_linea;
                        }

                        if ((wSubTotal - wDescuento) > 0 ) {
                            this.total_linea = (wSubTotal - wDescuento).toFixed(2);
                        } else {
                            this.descuento_linea = 0;
                            this.total_linea = wSubTotal;

                            swal.fire({
                                target: document.getElementById("modalInsertAbono"),
                                title: "Error!",
                                text: "El descuento por prestacion no puede ser mayor al total de la linea",
                                icon: "error",
                            });
                        }
                    } else {
                        this.total_linea = wSubTotal;
                        this.descuento_linea = 0;
                    }
                } else {
                    if (this.cantidad_linea == this.arrayPrestaciones[document.formLineasAbonos.selectIdPrestaciones.selectedIndex-1].cantidad_sesiones_abono) {
                        this.total_linea = this.arrayPrestaciones[document.formLineasAbonos.selectIdPrestaciones.selectedIndex-1].total_abono;
                    } else {        
                        this.total_linea = (this.cantidad_linea * this.coseguro_linea).toFixed(2);
                    }
                }
            },
            calculoTotal(){
                this.total = 0;
                
                if (this.total_sin_descuento>0) {
                    if (this.tipo_descuento == 1) {
                        var wDescuento_Recargo = (parseFloat(this.descuento)*parseFloat(this.total_sin_descuento)/100).toFixed(2);

                    } else {
                        var wDescuento_Recargo = parseFloat(this.descuento);
                    }
                    
                    if (this.descuento_recargo == 1) {
                        if (wDescuento_Recargo < this.total_sin_descuento) {
                            this.total = ( parseFloat(this.total_sin_descuento) - parseFloat(wDescuento_Recargo)).toFixed(2);
                        } else {
                            this.descuento = 0;
                            this.total = this.total_sin_descuento;

                            swal.fire({
                                target: document.getElementById("modalInsertAbono"),
                                title: "Error!",
                                text: "El descuento general no puede ser mayor al total de la operacion",
                                icon: "error",
                            });
                        }
                    } else {
                        this.total = (parseFloat(this.total_sin_descuento) + parseFloat(wDescuento_Recargo)).toFixed(2);
                    }
                } else {
                    this.descuento = 0;
                }

                // Calcula IVA y Gravado si llevara
                if (this.total>0 && this.tipo_movimiento_caja==2 && this.id_condicion_iva_empresa_facturacion_caja==this.id_condicion_iva_ri) {
                    if (this.id_tasa_iva_caja > 0) {
                        if (this.iva_tasa_caja > 0) {
                            this.gravado_caja = (parseFloat(this.total)/(1+(parseFloat(this.iva_tasa_caja)/100))).toFixed(2);
                            this.iva_caja = (parseFloat(this.total) - parseFloat(this.gravado_caja)).toFixed(2);
                            this.exento_caja = 0;
                        } else {
                            this.gravado_caja = 0;
                            this.iva_caja = 0;
                            this.exento_caja = this.total;
                        }
                    }
                } else {
                    this.id_tasa_iva_caja = 0;
                    this.iva_tasa_caja = 0;
                    this.iva_descripcion_caja = 0;
                    this.iva_caja = 0;
                    this.gravado_caja = 0;
                    this.exento_caja = 0;
                }
            },
            getLineas(){
            	let me = this;
            	me.error = 0;
                me.errors = [];

                if (me.arrayPrestaciones.length > 0) {
                    var ret=false;

                    if (me.cantidad_linea > 0) {
	                    for (var i=0;i<this.arrayAbonosLineas.length;i++){
	                        if (me.arrayAbonosLineas[i].id_obra_social_prestaciones==me.id_prestacion_linea){
	                            ret=true;
	                        }
	                    }

	                    if (ret == true){
	                        me.error = 1;
	                        me.errors.push({Error: "La prestacion ya fue cargada"});
	                    } else {
                            // Nombre de Especialidadd
                            if (me.id_especialidad_linea == 0) {
                                var wespecialdiad = 'GENERAL';
                            } else {
                                var wespecialdiad = me.arrayEspecialidades[document.formLineasAbonos.selectIdEspecialidad.selectedIndex-1].descripcion;
                            }

                            // Nombre de Medico
                            if (me.id_medico_linea == 0) {
                                var wmedico = 'GENERAL';
                            } else {
                                var wmedico = me.arrayMedicos[document.formLineasAbonos.selectIdMedico.selectedIndex-1].medico;
                            }

                            // tipo de descuento
                            if (me.tipo_descuento_linea == 1) {
                                var wtipo_descuento = 'PORC. (%)';
                            } else {
                                var wtipo_descuento = 'IMPO. ($)';
                            }

                            // Orden Medica
                            if (me.id_obra_social_linea == me.id_obra_social_particular) {
                                me.orden_medica_linea = 1;
                                me.orden_medica_fecha_linea = me.fecha;
                                me.autorizado_linea = 1;
                                me.autorizado_fecha_linea = me.fecha;
                                me.tipo_facturacion_linea = 2;
                                me.pago_linea = 1;
                                me.pago_fecha_linea = me.fecha;
                                me.autorizado_token_linea = '';
                                me.autorizado_sesiones_linea = 0;
                            }

                            if (me.orden_medica_linea == 1){
                                var wvar_orden_medica = 'SI';
                            } else {
                                var wvar_orden_medica = 'NO';
                            }

                            // Autorizado
                            if (me.orden_medica_linea == 2) {
                                me.autorizado_linea = 2;
                                me.tipo_facturacion_linea = 1;
                                me.pago_linea = 2;
                                me.autorizado_token_linea = '';
                                me.autorizado_sesiones_linea = 0;
                            }

                            if (me.autorizado_linea == 1){
                                var wvar_autorizado_linea = 'SI';
                            } else {
                                var wvar_autorizado_linea = 'NO';
                            }

                            // Tipo de Facturacion
                            if (me.tipo_facturacion_linea == 1){
                                var wvar_tipo_facturacion = 'POR COLEGIO PROFESIONAL';
                            } else {
                                var wvar_tipo_facturacion = 'POR SISTEMA';
                                me.pago_linea = 2;
                            }

                            // Pago
                            if ( me.autorizado_linea == 2){
                                me.tipo_facturacion_linea = 1;
                                me.pago_linea = 2;
                            }
                            
                            if (me.pago_linea == 1){
                                var wvar_pago_linea = 'SI';
                            } else {
                                var wvar_pago_linea = 'NO';
                            }

                            // Tipo de turno
                            if (me.tipo_vencimiento_linea == 1) {
                                var wtipo_vencimiento = 'CANTIDAD';
                            } else {
                                if (me.tipo_vencimiento_linea == 2) {
                                    var wtipo_vencimiento = 'FECHA VENC.';
                                 } else {
                                    if (me.tipo_vencimiento_linea == 3) {
                                        var wtipo_vencimiento = 'CANTIDAD / FECHA VENC.';
                                    } else {
                                        var wtipo_vencimiento = '';
                                    }
                                }
                            }
                            // AGREGA AL ARRAYH
	                        me.arrayAbonosLineas.push({
                                id_especialidad : me.id_especialidad_linea,
                                especialidad : wespecialdiad, 
                                id_medico : me.id_medico_linea,
                                medico : wmedico,
	                        	id_obra_social : me.id_obra_social_linea,
	                        	obra_social : me.arrayObraSocial[document.formLineasAbonos.selectIdOSocial.selectedIndex-1].descripcion,
	                            id_obra_social_prestaciones : me.id_prestacion_linea,
	                            obra_social_prestaciones : me.arrayPrestaciones[document.formLineasAbonos.selectIdPrestaciones.selectedIndex-1].descripcion,
	                            cantidad : me.cantidad_linea,
	                            coseguro : me.coseguro_linea,
                                tipo_descuento :  me.tipo_descuento_linea,
                                tipo_descuento_descripcion : wtipo_descuento,
	                            descuento : me.descuento_linea,
	                            total : me.total_linea,
	                            tipo_vencimiento : me.tipo_vencimiento_linea,
                                tipo_vencimiento_descripcion : wtipo_vencimiento,
	                            fecha_vencimiento : me.fecha_vencimiento_linea,
                                saldo_cantidad : 0,
	                            observacion : me.arrayPrestaciones[document.formLineasAbonos.selectIdPrestaciones.selectedIndex-1].observacion,
                                orden_medica : me.orden_medica_linea,
                                orden_medica_descripcion : wvar_orden_medica,
                                orden_medica_fecha : me.orden_medica_fecha_linea,
                                autorizado : me.autorizado_linea,
                                autorizado_descripcion : wvar_autorizado_linea,
                                autorizado_fecha : me.autorizado_fecha_linea,
                                tipo_facturacion : me.tipo_facturacion_linea,
                                tipo_facturacion_descripcion : wvar_tipo_facturacion,
                                pago : me.pago_linea,
                                pago_descripcion : wvar_pago_linea,
                                pago_fecha : me.pago_fecha_linea,
                                autorizado_token : me.autorizado_token_linea,
                                autorizado_sesiones : me.autorizado_sesiones_linea
	                        });

                            me.total_sin_descuento = me.total_sin_descuento + parseFloat(me.total_linea);
                            me.calculoTotal();
	                    } 
	                }
                }
            },
            dropLineas(par){
                this.total_sin_descuento = this.total_sin_descuento - parseFloat(this.arrayAbonosLineas[par].total);
                this.calculoTotal();

                this.arrayAbonosLineas.splice(par, 1); 
            },
            lineasAbonos(){
                // Lineas
                let me = this;

                var url = this.ruta + '/abonos/lineas?id_abono='+this.id;
                axios.get(url).then(function (response) {
                    me.arrayAbonosLineas = response.data.lineas;
                });
            },
            selectLineas(id_abono){
                let me = this;
                this.arrayAbonosLineas = [];

                var url = this.ruta + '/abonos/lineas?id_abono='+id_abono;
                axios.get(url).then(function (response) {
                    me.arrayAbonosLineas = response.data.lineas;
                    //console.log(response);
                })
                    .catch(function (error) {
                        console.log(error);
                        //alert(error);
                });
            },
            selectTarjetas(){
                let me = this;
                this.arrayTarjetas = [];

                var url = this.ruta + '/tarjetas_creditos/select';
                axios.get(url).then(function (response) {
                    me.arrayTarjetas = response.data.select;

                    //console.log(response);
                })
                    .catch(function (error) {
                        console.log(error);
                        //alert(error);
                });
            },
            selectBancosPropios(){
                let me = this;
                this.arrayBancos_Propios = [];

                var url = this.ruta + '/bancos_propios/select';
                axios.get(url).then(function (response) {
                    me.arrayBancos_Propios = response.data.select;

                    //console.log(response);
                })
                    .catch(function (error) {
                        console.log(error);
                        //alert(error);
                });
            },
            selectTipoComprobantesBancos(){
                let me = this;
                this.arrayTipoComprobantes_Bancos = [];
                this.id_tipo_comprobante_banco_propio = 0;

                this.arrayMovimientos_Bancos_Propios = [];
                this.bancos_caja = 0;
                
                var url = this.ruta + '/tipo_comprobantes/select_bancos?imputacion_caja=1';
                axios.get(url).then(function (response) {
                    me.arrayTipoComprobantes_Bancos = response.data.select;
                    //console.log(response);
                })
                    .catch(function (error) {
                        console.log(error);
                        //alert(error);
                });
            },
            getSucursalCaja(origen){
                let me = this;
                switch(origen){
                    case 'movimientos_caja': {
                        this.numero_caja = 0;
                        this.tipo_numeracion_caja = 0;
                        this.id_tipo_comprobante_afip_caja = 0;

                        if (this.letra_caja == '') {
                            var url = this.ruta + "/sucursales/get?id_tipo_comprobante="+this.id_tipo_comprobante_caja+"&letra=&sucursal=" + this.sucursal_caja;
                        } else {
                            var url = this.ruta + "/sucursales/get_empresa?id_empresa_facturacion="+this.id_empresa_facturacion_caja+"&id_tipo_comprobante="+this.id_tipo_comprobante_caja+"&letra="+this.letra_caja+"&sucursal="+this.sucursal_caja;
                        }

                        axios.get(url).then(function (response) {
                            if (response.data.get.length !=0 ){
                                me.numero_caja = response.data.get[0]['ultimo_numero'] + 1;
                                me.tipo_numeracion_caja = response.data.get[0]['tipo_numeracion'];
                                me.id_tipo_comprobante_afip_caja = response.data.get[0]["id_tipo_comprobante_afip"];
                            } else {
                                me.numero_caja = 0;
                                me.tipo_numeracion_caja = 2;
                                me.id_tipo_comprobante_afip_caja = 0;
                            }
                            
                            // Habilita o desabilita el numero de la operacion
                            if (me.tipo_numeracion_caja == 1) {
                                me.isDisableNumero_Caja = true;
                            } else {
                                me.isDisableNumero_Caja = false;
                            }
                            //console.log(response);
                        }).catch(function (error) {
                            console.log(error);
                            //alert(error);
                        });
                    }
                    case 'tarjetas_creditos_movimientos': {
                        this.numero_tarjeta_credito = 0;
                        this.tipo_numeracion_tarjeta_credito = 0;

                        var url = this.ruta + "/sucursales/get?id_tipo_comprobante="+this.id_tipo_comprobantes_tarjetas_ingreso+"&letra=&sucursal="+this.sucursal_tarjeta_credito;
                        
                        axios.get(url).then(function (response) {
                            if (response.data.get.length!=0){
                                me.numero_tarjeta_credito = response.data.get[0]['ultimo_numero'] + 1;
                                me.tipo_numeracion_tarjeta_credito = response.data.get[0]['tipo_numeracion'];
                            } else {
                                me.numero_tarjeta_credito = 0;
                                me.tipo_numeracion_tarjeta_credito = 2;
                            }
                            
                            // Habilita o desabilita el numero de la operacion
                            if (me.tipo_numeracion_tarjeta_credito == 1) {
                                me.isDisableNumero_tarjeta_credito = true;
                            } else {
                                me.isDisableNumero_tarjeta_credito = false;
                            }

                            //console.log(response);
                        })
                            .catch(function (error) {
                                console.log(error);
                                //alert(error);
                        });

                        break;
                    }
                    case 'bancos_propios_movimientos': {
                        this.numero_banco_propio = 0;
                        this.tipo_numeracion_banco_propio = 0;

                        var url = this.ruta + "/sucursales/get?id_tipo_comprobante="+this.id_tipo_comprobante_banco_propio+"&letra=&sucursal="+this.sucursal_banco_propio;
                        
                        axios.get(url).then(function (response) {
                            if (response.data.get.length!=0){
                                me.numero_banco_propio = response.data.get[0]['ultimo_numero'] + 1;
                                me.tipo_numeracion_banco_propio = response.data.get[0]['tipo_numeracion'];
                            } else {
                                me.numero_banco_propio = 0;
                                me.tipo_numeracion_banco_propio = 2;
                            }
                            
                            // Habilita o desabilita el numero de la operacion
                            if (me.tipo_numeracion_banco_propio == 1) {
                                me.isDisableNumero_bancos_propios = true;
                            } else {
                                me.isDisableNumero_bancos_propios = false;
                            }

                            //console.log(response);
                        })
                            .catch(function (error) {
                                console.log(error);
                                //alert(error);
                        });

                        break;
                    }
                }   
            },
            selectBancos(search, loading){
                if (search.length) {
                    let me = this;
                    this.arrayBancos = [];
                    loading(true)

                    var url = this.ruta + '/bancos/select?filtro='+search;
                    axios.get(url).then(function (response) {
                        let respuesta = response.data;
                        q: search
                        me.arrayBancos = respuesta.bancos;
                        loading(false)
                        //console.log(response);
                    }).catch(function (error) {
                        console.log(error);
                        //alert(error);
                    });
                }
            },
            getDatosBanco(val1){
                let me = this;
                me.loading = true;

                me.id_banco_cheque_tercero = 0;
                me.banco_cheque_tercero = '';
                me.numero_banco_cheque_tercero = 0;
                me.descripcion_banco_cheque_tercero = '';

                me.arrayBancosSucursales = [];
                me.id_banco_sucursal_cheque_tercero = 0;
                me.banco_sucursal_cheque_tercero = '';
                me.numero_banco_sucursal_cheque_tercero = 0;
                me.descripcion_banco_sucursal_cheque_tercero = '';

                // CONTROLA 
                if (val1 != null) {
                    me.id_banco_cheque_tercero = val1.id;
                    me.banco_cheque_tercero = val1.banco;
                    me.numero_banco_cheque_tercero = val1.numero;
                    me.descripcion_banco_cheque_tercero = val1.descripcion;
                }
            },
            selectBancosSucursal(search, loading){
                if (search.length) {
                    let me = this;
                    this.arrayBancosSucursales = [];
                    loading(true)

                    var url = this.ruta + '/bancos_sucursales/select?id_banco='+this.id_banco_cheque_tercero+'&filtro='+search;
                    axios.get(url).then(function (response) {
                        let respuesta = response.data;
                        q: search
                        me.arrayBancosSucursales = respuesta.sucursales;
                        loading(false)
                        //console.log(response);
                    })
                        .catch(function (error) {
                            console.log(error);
                            //alert(error);
                    });
                }
            },
            getDatosBancoSucursal(val1){
                let me = this;
                me.loading = true;

                me.id_banco_sucursal_cheque_tercero = 0;
                me.banco_sucursal_cheque_tercero = '';
                me.numero_banco_sucursal_cheque_tercero = 0;
                me.descripcion_banco_sucursal_cheque_tercero = '';

                // CONTROLA 
                if (val1 != null) {
                    me.id_banco_sucursal_cheque_tercero = val1.id;
                    me.banco_sucursal_cheque_tercero = val1.sucursal;
                    me.numero_banco_sucursal_cheque_tercero = val1.numero;
                    me.descripcion_banco_sucursal_cheque_tercero = val1.descripcion;
                }
            },
            insertMovimientoTarjeta(){
                let me = this;
                this.error = 0;
                this.errors = [];

                if (this.total_tarjeta_credito<=0) {
                    this.error = 1;
                    this.errors.push({Error: "El total de la operacion NO tiene que ser menor o igual a CERO!!!"});
                } else {
                    var wtotal_tarjeta = 0;
                    for (var i=0;i<this.arrayMovimientos_Tajetas.length;i++){
                        var wtotal_tarjeta = wtotal_tarjeta + parseFloat(this.arrayMovimientos_Tajetas[i].total);
                    }

                    if ((parseFloat(wtotal_tarjeta) + parseFloat(this.total_tarjeta_credito) + parseFloat(this.efectivo_caja) + parseFloat(this.bancos_caja) + parseFloat(this.cheques_caja) + parseFloat(this.otros_caja)) > this.total) {
                        this.error = 1;
                        this.errors.push({Error: "El total de tarjeta de credito es superios al total de la operación"});
                    }
                }

                if (this.error == 0){
                    this.arrayMovimientos_Tajetas.push({
                        id : 0,
                        id_tarjeta_credito : me.id_id_tarjeta_credito,
                        tarjeta_descripcion : me.arrayTarjetas[document.formNuevoMovimientoTarjeta.selectIdTarjeta.selectedIndex - 1].descripcion,
                        id_tipo_comprobante : me.id_tipo_comprobantes_tarjetas_ingreso,
                        sucursal : me.sucursal_tarjeta_credito,
                        numero : me.numero_tarjeta_credito,
                        lote : me.lote_tarjeta_credito,
                        cupon : me.cupon_tarjeta_credito,
                        cuotas : me.cuotas_tarjeta_credito,
                        total : me.total_tarjeta_credito,
                        id_movimiento_caja : 0
                    });

                    me.tarjetas_caja = parseFloat(wtotal_tarjeta) + parseFloat(me.total_tarjeta_credito);
                    me.ControlEntrega();
                    me.cerrarModal('nuevo_movimiento_tarjetas');
                }
            },
            dropMovimientoTarjeta(par){
                let me = this;
                me.tarjetas_caja = me.tarjetas_caja - parseFloat(me.arrayMovimientos_Tajetas[par].total);
                me.arrayMovimientos_Tajetas.splice(par, 1); 
                me.ControlEntrega();
            },
            insertMovimientoBancoPropio(){
                let me = this;
                this.error = 0;
                this.errors = [];

                if (this.total_banco_propio<=0) {
                    this.error = 1;
                    this.errors.push({Error: "El total de la operacion NO tiene que ser menor o igual a CERO!!!"});
                } else {
                    var wtotal_bancopropio = 0;
                    for (var i=0;i<this.arrayMovimientos_Bancos_Propios.length;i++){
                        var wtotal_bancopropio = wtotal_bancopropio + parseFloat(this.arrayMovimientos_Bancos_Propios[i].total);
                    }

                    if ((parseFloat(wtotal_bancopropio) + parseFloat(this.total_banco_propio) + parseFloat(this.efectivo_caja) + parseFloat(this.tarjetas_caja) + parseFloat(this.cheques_caja) + parseFloat(this.otros_caja)) > this.total) {
                        this.error = 1;
                        this.errors.push({Error: "El total de bancos es superios al total de la operación"});
                    }
                }

                if (this.error == 0){
                    this.arrayMovimientos_Bancos_Propios.push({
                        id : 0,
                        id_banco_propio : me.id_id_banco_propio,
                        banco_propio_descripcion : me.arrayBancos_Propios[document.formNuevoMovimientoBancoPropio.selectIdBancoPropio.selectedIndex - 1].descripcion,
                        id_tipo_comprobante : me.arrayTipoComprobantes_Bancos[document.formNuevoMovimientoBancoPropio.selectIdTipoComprobanteBanco.selectedIndex - 1].id,
                        tipo_comprobante_descripcion : me.arrayTipoComprobantes_Bancos[document.formNuevoMovimientoBancoPropio.selectIdTipoComprobanteBanco.selectedIndex - 1].descripcion,
                        sucursal : me.sucursal_banco_propio,
                        numero : me.numero_banco_propio,
                        total : me.total_banco_propio,
                        id_movimiento_caja : 0
                    });

                    me.bancos_caja = parseFloat(wtotal_bancopropio) + parseFloat(me.total_banco_propio);
                    me.ControlEntrega();
                    me.cerrarModal('nuevo_movimiento_bancos_propios');
                }
            },
            dropMovimientoBancoPropio(par){
                let me = this;
                me.bancos_caja = me.bancos_caja - parseFloat(me.arrayMovimientos_Bancos_Propios[par].total);
                me.arrayMovimientos_Bancos_Propios.splice(par, 1); 
                me.ControlEntrega();
            },
            insertMovimientoChequeTercero(){
                let me = this;
                this.error = 0;
                this.errors = [];

                if (this.total_cheque_tercero<=0) {
                    this.error = 1;
                    this.errors.push({Error: "El total de la operacion NO tiene que ser menor o igual a CERO!!!"});
                } else {
                    var wtotal_chequetercero = 0;
                    for (var i=0;i<this.arrayMovimientos_Cheques_Terceros.length;i++){
                        var wtotal_chequetercero = wtotal_chequetercero + parseFloat(this.arrayMovimientos_Cheques_Terceros[i].total);
                    }

                    if ((parseFloat(wtotal_chequetercero) + parseFloat(this.total_cheque_tercero) + parseFloat(this.efectivo_caja) + parseFloat(this.tarjetas_caja) + parseFloat(this.bancos_caja) + parseFloat(this.otros_caja)) > this.total) {
                        this.error = 1;
                        this.errors.push({Error: "El total de cheques es superios al total de la operación"});
                    }
                }

                if (this.error == 0){
                    this.arrayMovimientos_Cheques_Terceros.push({
                        id : 0,
                        fecha : me.fecha_cheque_tercero,
                        fecha_cobro : me.fecha_cobro_cheque_tercero,
                        echeq : me.echeq_cheque_tercero,
                        echeq_numero : me.echeq_numero_cheque_tercero,
                        titular : me.titular_cheque_tercero,
                        cuit_titular : me.cuit_titular_cheque_tercero,
                        numero : me.numero_cheque_tercero,
                        numero_cuenta : me.numero_cuenta_cheque_tercero,
                        total : me.total_cheque_tercero,
                        id_banco : me.id_banco_cheque_tercero,
                        banco_numero : me.numero_banco_cheque_tercero,
                        banco_descripcion : me.descripcion_banco_cheque_tercero,
                        id_banco_sucursal : me.id_banco_sucursal_cheque_tercero,
                        banco_sucursal_numero : me.numero_banco_sucursal_cheque_tercero,
                        banco_sucursal_descripcion : me.descripcion_banco_sucursal_cheque_tercero,
                        id_movimiento_caja : 0
                    });
                    
                    me.cheques_caja = parseFloat(wtotal_chequetercero) + parseFloat(me.total_cheque_tercero);
                    me.ControlEntrega();
                    me.cerrarModal('nuevo_movimiento_cheques_terceros');
                }
            },
            dropMovimientoChequeTercero(par){
                let me = this;
                me.cheques_caja = me.cheques_caja - parseFloat(me.arrayMovimientos_Cheques_Terceros[par].total);
                me.arrayMovimientos_Cheques_Terceros.splice(par, 1); 
                me.ControlEntrega();
            },
            getMovimientoCaja(par){
                let me = this;
                // MOVIMIENTO DE CAJA
                var url = this.ruta + '/movimientos_caja/get_movimiento_abono?id_abono='+par;
                axios.get(url).then(function (response) {
                    if (response.data.movimiento.length == 1) {
                        me.detalle_movimiento_caja = response.data.movimiento[0]['comprobante'];
                        me.sucursal_caja = response.data.movimiento[0]['sucursal'];
                    } else {
                        // MOVIMIENTO DE VENTA
                        var url = me.ruta + '/ventas/get_movimiento_abono?id_abono='+par;
                        axios.get(url).then(function (response) {
                            if (response.data.movimiento.length == 1) {
                                me.detalle_movimiento_caja = response.data.movimiento[0]['comprobante'];
                                me.sucursal_caja = response.data.movimiento[0]['sucursal'];
                            }
                        }).catch(function (error) {
                            console.log(error);
                            //alert(error);
                        });
                    }
                }).catch(function (error) {
                    console.log(error);
                    //alert(error);
                });
            },
            getMovimientoCajaLineas(par){
                let me = this;
                // MOVIMIENTO DE CAJA
                var url = this.ruta + '/movimientos_caja/get_movimiento_abono_lineas?id_abono='+par;
                axios.get(url).then(function (response) {
                    me.arrayMovimientoCajaLineas = response.data.movimientos;
                }).catch(function (error) {
                    console.log(error);
                    //alert(error);
                });
            },
            ControlEntrega(){
                if (this.condicion_caja == 3) {
                    if (this.tipo_forma_pago ==1) {
                        this.entrega_caja = (parseFloat(this.total) - parseFloat(this.efectivo_efectivo_caja) - parseFloat(this.efectivo_tarjeta_caja) - parseFloat(this.efectivo_bancos_caja) - parseFloat(this.efectivo_cheques_caja) - parseFloat(this.efectivo_otros_caja)).toFixed(2);
                    } else {
                        this.entrega_caja = (parseFloat(this.total) - parseFloat(this.efectivo_caja) - parseFloat(this.tarjetas_caja) - parseFloat(this.bancos_caja) - parseFloat(this.cheques_caja) - parseFloat(this.otros_caja)).toFixed(2);
                    }
                } else {
                    this.entrega_caja = 0;
                }
            },
            impresiones(par_modo, par_id) {
                let me = this;

                switch(par_modo){
                    case 'sesiones': {
                        window.open(this.ruta + "/abonos/listado_sesiones/" + this.id_paciente + "/" + this.id_paciente + "/"+ par_id, "_blank")

                        break;
                    }
                }
            },
            entregaOrdenMedica(){
                let me = this;

                swal.fire({
                    title: 'Confirma entrega de Orden Medica?',
                    //text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Si, Aceptar!',
                    cancelButtonText: 'No, cancelar!',
                    customClass: {
                        confirmButton: 'btn btn-success',
                        cancelButton: 'btn btn-danger'
                    },
                    buttonsStyling: false,
                    reverseButtons: true,
                    target: document.getElementById("modalEditaLineasAbonos"),
                }).then((result) => {
                    if (result.isConfirmed) {
                        let me = this;

                        axios.put(this.ruta + '/abonos/entrega_orden_medica',{
                            'id' : this.id_linea,
                            'orden_medica_fecha' : this.orden_medica_fecha_edita
                        }).then(function (response){
                            me.lineasAbonos();
                            me.cerrarModal('edita_abono');

                            swal.fire({
                                target: document.getElementById("modalConsultaAbono"),
                                title: "Actualizado!",
                                text: "El registro Seleccionada fue Actualizado con EXITO.",
                                icon: "success",
                            });
                        }).catch(function (error) {
                            swal.fire({
                                target: document.getElementById("modalEditaLineasAbonos"),
                                title: "Error!",
                                text: "Debido a un error no pudo actualizarse el Registro Seleccionado!",
                                icon: "error"
                            })
                        });
                    } else if (result.dismiss === swal.DismissReason.cancel) {
                        // Mensaje para mostrar un mesnaje
                    }
                })
            },
            confirmaAutorizacion(){
                let me = this;

                swal.fire({
                    title: 'Confirma Autorizacion de prestación?',
                    //text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Si, Aceptar!',
                    cancelButtonText: 'No, cancelar!',
                    customClass: {
                        confirmButton: 'btn btn-success',
                        cancelButton: 'btn btn-danger'
                    },
                    buttonsStyling: false,
                    reverseButtons: true,
                    target: document.getElementById("modalEditaLineasAbonos"),
                }).then((result) => {
                    if (result.isConfirmed) {
                        let me = this;

                        axios.put(this.ruta + '/abonos/confirma_autorizacion',{
                            'id' : this.id_linea,
                            'autorizado_fecha' : this.autorizado_fecha_edita,
                            'autorizado_token' : this.autorizado_token_edita,
                            'autorizado_sesiones' : this.autorizado_sesiones_edita
                            
                        }).then(function (response){
                            me.lineasAbonos();
                            me.cerrarModal('edita_abono');

                            swal.fire({
                                target: document.getElementById("modalConsultaAbono"),
                                title: "Actualizado!",
                                text: "El registro Seleccionada fue Actualizado con EXITO.",
                                icon: "success",
                            });
                        }).catch(function (error) {
                            swal.fire({
                                target: document.getElementById("modalEditaLineasAbonos"),
                                title: "Error!",
                                text: "Debido a un error no pudo actualizarse el Registro Seleccionado!",
                                icon: "error"
                            })
                        });
                    } else if (result.dismiss === swal.DismissReason.cancel) {
                        // Mensaje para mostrar un mesnaje
                    }
                })
            },
            editaTipoFacturacion(){
                let me = this;

                swal.fire({
                    title: 'Confirma cambios en el tipo de facturación?',
                    //text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Si, Aceptar!',
                    cancelButtonText: 'No, cancelar!',
                    customClass: {
                        confirmButton: 'btn btn-success',
                        cancelButton: 'btn btn-danger'
                    },
                    buttonsStyling: false,
                    reverseButtons: true,
                    target: document.getElementById("modalEditaLineasAbonos"),
                }).then((result) => {
                    if (result.isConfirmed) {
                        let me = this;

                        axios.put(this.ruta + '/abonos/edita_tipo_facturacion',{
                            'id' : this.id_linea,
                            'tipo_facturacion' : this.tipo_facturacion_edita
                        }).then(function (response){
                            me.lineasAbonos();
                            me.cerrarModal('edita_abono');

                            swal.fire({
                                target: document.getElementById("modalConsultaAbono"),
                                title: "Actualizado!",
                                text: "El registro Seleccionada fue Actualizado con EXITO.",
                                icon: "success",
                            });
                        }).catch(function (error) {
                            swal.fire({
                                target: document.getElementById("modalEditaLineasAbonos"),
                                title: "Error!",
                                text: "Debido a un error no pudo actualizarse el Registro Seleccionado!",
                                icon: "error"
                            })
                        });
                    } else if (result.dismiss === swal.DismissReason.cancel) {
                        // Mensaje para mostrar un mesnaje
                    }
                })
            },
            confirmaPago(){
                let me = this;

                swal.fire({
                    title: 'Confirma Pago de la prestación?',
                    //text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Si, Aceptar!',
                    cancelButtonText: 'No, cancelar!',
                    customClass: {
                        confirmButton: 'btn btn-success',
                        cancelButton: 'btn btn-danger'
                    },
                    buttonsStyling: false,
                    reverseButtons: true,
                    target: document.getElementById("modalEditaLineasAbonos"),
                }).then((result) => {
                    if (result.isConfirmed) {
                        let me = this;

                        axios.put(this.ruta + '/abonos/confirma_pago',{
                            'id' : this.id_linea,
                            'pago_fecha' : this.pago_fecha_edita
                        }).then(function (response){
                            me.lineasAbonos();
                            me.cerrarModal('edita_abono');

                            swal.fire({
                                target: document.getElementById("modalConsultaAbono"),
                                title: "Actualizado!",
                                text: "El registro Seleccionada fue Actualizado con EXITO.",
                                icon: "success",
                            });
                        }).catch(function (error) {
                            swal.fire({
                                target: document.getElementById("modalEditaLineasAbonos"),
                                title: "Error!",
                                text: "Debido a un error no pudo actualizarse el Registro Seleccionado!",
                                icon: "error"
                            })
                        });
                    } else if (result.dismiss === swal.DismissReason.cancel) {
                        // Mensaje para mostrar un mesnaje
                    }
                })
            },
            selectPrestacionesParticular() {
                let me = this;
                me.arrayPrestacionesParticular = [];

                var url = this.ruta + "/obra_social_prestaciones/select?id_obra_social="+this.id_obra_social_particular+"&tipo=1";
                axios.get(url).then(function (response) {
                    me.arrayPrestacionesParticular = response.data.select;
                    //console.log(response);
                }).catch(function (error) {
                    console.log(error);
                    //alert(error);
                    });
            },
            getTurnosEdita(){
                let me = this;
                this.arrayTurnosEdita = [];

                var url = this.ruta + "/turnos/asigna_turnos_abono_select?id_paciente=" + me.id_paciente + "&desde_fecha=" + me.desde_fecha + "&hasta_fecha=" + me.hasta_fecha + "&id_prestacion=" + me.id_prestaciones_edita;
                //alert(url);
                axios.get(url).then(function (response) {
                    me.arrayTurnosEdita = response.data.select;
                    //console.log(response);
                }).catch(function (error) {
                    console.log(error);
                    //alert(error);
                });
            },
            seleccionarTodoTurnosEdita(){
            for (var i=0; i<this.arrayTurnosEdita.length; i++){
                if (this.seleccionarEdita == true) {
                    this.arrayTurnosEdita[i].accion = true;
                } else {
                    this.arrayTurnosEdita[i].accion = false;
                }
                
            }
            },
            asignarTurnosEdita(){
                this.error = 0;
                this.errors = [];

                let me = this;

                swal.fire({
                    title: 'Confirma asignar turnos seleccionados?',
                    text: "Recuerde que este proceso asignara todos turnos seleccionado al detalle del abono seleccionado, sin posibilidad e revertir el proceso",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Si, Aceptar!',
                    cancelButtonText: 'No, cancelar!',
                    customClass: {
                        confirmButton: 'btn btn-success',
                        cancelButton: 'btn btn-danger'
                    },
                    buttonsStyling: false,
                    reverseButtons: true,
                    target: document.getElementById("modalEditaLineasAbonos"),
                }).then((result) => {
                    if (result.isConfirmed) {
                        axios.put(this.ruta + "/turnos/asigna_turnos_abono", {
                            'id_paciente' : this.id_paciente,
                            'id_paciente_abono_linea' : this.id_linea,
                            'id_obra_social' : this.id_obra_social_edita,
                            'id_obra_social_prestacion' : this.id_obra_social_prestacion_edita,
                            'turnos' : this.arrayTurnosEdita
                        }).then(function (response) {
                            me.getTurnosEdita();
                            me.lineasAbonos();

                            swal.fire({
                                title: 'Asignados!',
                                text: 'Los turnos fueron asignados con EXITO!!.',
                                icon: 'success',
                                target: document.getElementById("modalEditaLineasAbonos")
                            });

                        }).catch(function (error) {
                            swal.fire({
                                title: 'Error!',
                                text: 'Los turnos NO pudieron ser asignados.',
                                icon: 'error',
                                target: document.getElementById("modalEditaLineasAbonos"),
                            });
                            //me.errors = error.response.data.message;
                        });
                    } else if (result.dismiss === swal.DismissReason.cancel) {
                        // Mensaje para mostrar un mesnaje
                    }
                })
            },
            selectEmpresaFacturacion(){
			    let me = this;
                this.arrayEmpresaFacturacion = [];
                
                var url = this.ruta + '/empresas_facturacion/select';
                axios.get(url).then(function (response) {
                    me.arrayEmpresaFacturacion = response.data.select;
                    
                    //console.log(response);
                }).catch(function (error) {
                    console.log(error);
                    //alert(error);
                });
            },
            selectCondicion_IVA(){
                let me = this;
                this.arrayCondicionIVA = [];
                
                var url = this.ruta + '/condicion_iva/select';
                axios.get(url).then(function (response) {
                    me.arrayCondicionIVA = response.data.select;
                    //console.log(response);
                }).catch(function (error) {
                    console.log(error);
                    //alert(error);
                });
            },
            cambioTipoComprobanteCaja(){
                this.letra_caja = '';
                this.tipo_documento_afip_caja = 0;
				this.cuit_caja = '';
                this.descripcion_linea_caja = '';
                this.id_tasa_iva_caja = 0;
                this.iva_tasa_caja = 0;
                this.iva_descripcion_caja = '';
                this.iva_caja = 0;
                this.gravado_caja = 0;
                this.exento_caja = 0;

                if (this.tipo_movimiento_caja == 1){
                    this.id_tipo_comprobante_caja = this.id_tipo_comprobantes_caja_abonos;
                    this.id_empresa_facturacion_caja = 0;
                    this.id_condicion_iva_empresa_facturacion_caja = 0;
                    this.cuit_empresa_facturacion_caja = '';
                    this.tipo_actividad_empresa_facturacion_caja = 0;
                } else {
                    this.id_tipo_comprobante_caja = this.id_tipo_comprobantes_ventas_facturas;
                    this.id_empresa_facturacion_caja = this.arrayEmpresaFacturacion[0].id;
                    this.id_condicion_iva_empresa_facturacion_caja = this.arrayEmpresaFacturacion[0].id_condicion_iva_empresa;
                    this.cuit_empresa_facturacion_caja = this.arrayEmpresaFacturacion[0].cuit;
                    this.tipo_actividad_empresa_facturacion_caja = this.arrayEmpresaFacturacion[0].tipo_actividad;
                    this.descripcion_linea_caja = 'ABONO NRO: ' + this.numero;

                    //this.getLetra(); (NO PUEDO LLAMAR A LA FUNCION PORQUE DA ERROR DEL selectedIndex POR LO QUE TENGO QUE REPETIR EL CODIGO)
                    if  (this.imputacion_iva_ventas_facturas<3) {
                        if (this.id_condicion_iva_empresa_facturacion_caja == this.id_condicion_iva_ri) {
                            // controla la condidion de IVA del paciente 
                            if (this.id_condicion_iva_empresa == this.id_condicion_iva_ri) {
                                if (this.arrayEmpresaFacturacion[0].facturacion_m == 1) {
                                    this.letra_caja = 'M';
                                } else {
                                    this.letra_caja = 'A'
                                }
                            } else {
                                this.letra_caja = 'B';
                            }
                        } else { 
                            this.letra_caja = 'C';
                        }
                    }

                    // TIPO DE DOCUMENTO AFIP
                    if (this.letra_caja == 'A'){
                        this.tipo_documento_afip_caja = 80;
                        this.cuit_caja = this.cuit;
                    } else {
                        if (this.id_condicion_iva_empresa != this.id_condicion_iva_cf){
                            this.tipo_documento_afip_caja = 80;
                            this.cuit_caja = this.cuit;
                        } else {
                            this.tipo_documento_afip_caja = 96;
                            this.cuit_caja = this.dni.toString();
                        }
                    }
                }

                this.getSucursalCaja("movimientos_caja");
            },
            getLetra(){
                this.letra_caja = '';
                this.tipo_documento_afip_caja = 0;
				this.cuit_caja = '';
                
                var wIndex = document.formLineasAbonos.selectIdEmpresaFacturacion.selectedIndex;
                
                // Condicion de IVA de la Empresa
                this.id_condicion_iva_empresa_facturacion_caja = this.arrayEmpresaFacturacion[wIndex].id_condicion_iva_empresa;
                this.cuit_empresa_facturacion_caja = this.arrayEmpresaFacturacion[wIndex].cuit;
                this.tipo_actividad_empresa_facturacion_caja = this.arrayEmpresaFacturacion[wIndex].tipo_actividad;

                if  (this.imputacion_iva_ventas_facturas<3) {
                    if (this.id_condicion_iva_empresa_facturacion_caja == this.id_condicion_iva_ri) {
                        // controla la condidion de IVA del paciente 
                        if (this.id_condicion_iva_empresa == this.id_condicion_iva_ri) {
                            if (this.arrayEmpresaFacturacion[wIndex].facturacion_m == 1) {
                                this.letra_caja = 'M';
                            } else {
                                this.letra_caja = 'A'
                            }
                        } else {
                            this.letra_caja = 'B';
                        }
                    } else {
                        this.letra_caja = 'C';
                    }

                    this.calculoTotal();
                }

                // TIPO DE DOCUMENTO AFIP
                if (this.letra_caja == 'A'){
                    this.tipo_documento_afip_caja = 80;
                    this.cuit_caja = this.cuit;
                } else {
                    if (this.id_condicion_iva_empresa != this.id_condicion_iva_cf){
                        this.tipo_documento_afip_caja = 80;
                        this.cuit_caja = this.cuit;
                    } else {
                        this.tipo_documento_afip_caja = 96;
                        this.cuit_caja = this.dni.toString();
                    }
                }

                this.getSucursalCaja("movimientos_caja");
            },
            getTasaIVA(){
                if (this.tipo_movimiento_caja==2 && this.id_condicion_iva_empresa_facturacion_caja==this.id_condicion_iva_ri) {
                    
                    var wIndex = document.formLineasAbonos.selectIdTasaIVA.selectedIndex - 1;

                    this.iva_tasa_caja = this.arrayTasaIVA[wIndex].tasa;
                    this.iva_descripcion_caja = this.arrayTasaIVA[wIndex].descripcion;

                    this.calculoTotal(); 
                }
            },
            selectTasa_IVA(){
                let me = this;
                this.arrayTasaIVA = [];
                
                var url = this.ruta + '/tasas_iva/select';
                axios.get(url).then(function (response) {
                    me.arrayTasaIVA = response.data.select;
                    //console.log(response);
                }).catch(function (error) {
                    console.log(error);
                    //alert(error); 
                });
            },
            obtenerCAE(par_id_venta, par_id_empresa_facturacion, par_letra, par_cuit_empresa, par_tipo_actividad, par_fecha, par_id_tipo_comprobante, par_id_tipo_comprobante_afip, par_sucursal, par_tipo_documento_afip, par_cuit, par_total, par_gravado, par_exento, par_iva) {
                let me = this; 

                // Obtiene el IVA en Array
                if (par_iva > 0){
                    var url = this.ruta + '/ventas/get_iva?id_venta='+par_id_venta;
                    axios.get(url).then(function (response) {
                        me.arrayIVAVentas = response.data.iva;
                        //console.log(response);
                    }).catch(function (error) {
                        console.log(error);
                        //alert(error);
                    });
                }
                

                // Si es C, el gravado lo iguala al total
                if (par_letra == 'C') {
                    par_gravado = par_total;
                }

                // REGISTRAR
                axios.put(me.ruta + '/webService/indexWS',{
                    'id_venta' : par_id_venta,
                    'cuit' : par_cuit_empresa,
                    'tipo_actividad' : par_tipo_actividad,
                    'fecha' : par_fecha, 
                    'tipo_comprobante' : par_id_tipo_comprobante_afip,
                    'punto_venta' : par_sucursal,
                    'tipo_documento_afip' : par_tipo_documento_afip, 
                    'cuit_cliente' : par_cuit,
                    'metodo' : 'RegistraCAE',
                    'total' : par_total,
                    'no_gravado' : 0,
                    'gravado' : par_gravado,
                    'exento' : par_exento,
                    'otros' : 0,
                    'iva' : par_iva,
                    'iva_lineas' : this.arrayIVAVentas
                }).then(function (response){
                    if (response.data["ERROR"]) {
                        swal.fire({
                            title: "Error al obtener el CAE!",
                            text: response.data["ERROR_DESC"],
                            icon: "error"
                        });
                    } else {
                        var varNumero = response.data["FE"]["CbteDesde"];
                        var varCAE = response.data["FE"]["CAE"];
                        var varFchVto = response.data["FE"]["CAEFchVto"].substring(6, 8) + '/' + response.data["FE"]["CAEFchVto"].substring(4, 6) + '/' + response.data["FE"]["CAEFchVto"].substring(0, 4);
                        //var varTotal = response.data["FE"]["ImpNeto"];

                        swal.fire({
                            title: "El CAE fue registrado correctamente!",
                            text: "Numero: " + varNumero + " - CAE: " + varCAE + " - Fecha Vto.: " + varFchVto,
                            icon: "success"
                        });

                        // IMPRESION DIRECTA
                        var url = me.ruta + "/sucursales/get_empresa?id_empresa_facturacion="+par_id_empresa_facturacion+"&id_tipo_comprobante="+par_id_tipo_comprobante+"&letra="+par_letra+"&sucursal="+par_sucursal;
                        axios.get(url).then(function (response) {
                            if (response.data.get.length != 0 && response.data.get[0]['imprime'] == 1){
                                window.open(me.ruta + '/ventas/imprime_ventas_cae/'+par_id_venta, '_blank');
                            } 
                        }).catch(function (error) {
                            console.log(error);
                            //alert(error);
                        });
                    }
                }).catch(function (error) {
                    swal.fire({
                        title: "Error al obtener el CAE!",
                        text: "Hubo un error inesperado, no contemplado por el sistema. Por favor comunicarse con SERVICIO TECNICO de PRONET SI",
                        icon: "error"
                    });
                });

                // Reinicia el Array de IVA
                this.arrayIVAVentas = [];
            },
            obtieneAbonosCopia(){
                let me = this;

                var url = this.ruta + '/abonos/get_abono_copia?desdeFechaOrigen='+this.desdeFechaOrigenCopia+'&hastaFechaOrigen='+this.hastaFechaOrigenCopia+'&id_medico='+this.id_medico_copia+'&id_especialidad='+this.id_especialidad_copia;
                axios.get(url).then(function (response) {
                    me.arrayAbonosCopia = response.data.abonos;

                    if (me.arrayAbonosCopia.length == 0) {
                        swal.fire( {
                            target: document.getElementById("modalCopiaAbono"),
                            title: "Error!",
                            text: "No existen registros disponibles para el proceso que desea realizar",
                            icon: "error"
                        })
                    }
                }).catch(function (error) {
                    console.log(error);
                    //alert(error);
                });
            },
            seleccionarTodoAbonos(){
                for (var i=0; i<this.arrayAbonosCopia.length; i++){
                    if (this.seleccionarCopia == true) {
                        this.arrayAbonosCopia[i].selecciona = true;
                    } else {
                        this.arrayAbonosCopia[i].selecciona = false;
                    }
                    
                }
            },
            copiaAbonos(){
                this.error = 0;
                this.errors = [];

                let me = this;

                if (me.arrayAbonosCopia.length > 0) {
                    swal.fire({
                        title: 'Confirma el copia abonos?',
                        text: "Recuerde que este proceso copia los abonos seleccionados. Una vez realizado este proceso, no se puede volver atras. ",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Si, Aceptar!',
                        cancelButtonText: 'No, cancelar!',
                        customClass: {
                            confirmButton: 'btn btn-success',
                            cancelButton: 'btn btn-danger'
                        },
                        buttonsStyling: false,
                        reverseButtons: true,
                        target: document.getElementById("modalCopiaAbono")
                    }).then((result) => {
                        if (result.value) {
                            let me = this;

                            axios.post(this.ruta + "/abonos/store_abono_copia",{
                                'id_especialidad': me.id_especialidad_copia,
                                'id_medico': me.id_medico_copia,
                                'fecha': me.fechaAbonoCopia,
                                'tipo_vencimiento' : me.tipoVencimientoCopia,
                                'fecha_vencimiento' : me.fechaVencimientoCopia,
                                'abonos': me.arrayAbonosCopia,
                            }).then(function (response){
                                me.listarCampos(1, me.busqueda);
                                me.cerrarModal('copia');

                                swal.fire({
                                    title: 'Copiado!',
                                    text: 'Los abonos ya fue copiado con exito!!!',
                                    icon: 'success'
                                })
                            }).catch(function (error) {
                                me.error = 1;
                                me.errors = error.response.data.errors;

                                swal.fire({
                                    title: 'Error!',
                                    text: 'Debido a un error no pudo se puedo copiar los abonos seleccionados!!',
                                    icon: 'error',
                                    target: document.getElementById("modalCopiaAbono")
                                })
                                //console.log(error);
                            });
                        } else if (
                            // Read more about handling dismissals
                            result.dismiss === swal.DismissReason.cancel
                        ) {
                            // Mensaje para mostrar un mesnaje
                        }
                    })
                } else {
                    me.error = 1;
                    me.errors.push({Error: "No posee ninguna prestacoin cargada!!!"});
                }
            },
            selectParametrosGenerales(){
                this.id_obra_social_particular = 0;
                this.id_tipo_comprobantes_caja_abonos = 0;
                this.id_tipo_comprobantes_tarjetas_ingreso = 0;
                this.tipo_forma_pago = 0;
                this.descuentos_prestaciones = 0;
                this.descuentos_generales = 0;
                
                let me = this;
                var url = this.ruta + '/parametros_generales/select';

                axios.get(url).then(function (response) {
                    me.id_obra_social_particular = response.data.select[0]['id_obra_social_particular'];
                    me.id_tipo_comprobantes_caja_abonos = response.data.select[0]['id_tipo_comprobantes_caja_abonos'];
                    me.id_tipo_comprobantes_ventas_facturas = response.data.select[0]['id_tipo_comprobantes_ventas_facturas'];
                    me.id_tipo_comprobantes_tarjetas_ingreso = response.data.select[0]['id_tipo_comprobantes_tarjetas_ingreso'];
                    me.tipo_forma_pago = response.data.select[0]['tipo_forma_pago'];
                    me.descuentos_prestaciones = response.data.select[0]['descuentos_prestaciones'];
                    me.descuentos_generales = response.data.select[0]['descuentos_generales'];
                    me.id_condicion_iva_cf = response.data.select[0]["id_condicion_iva_empresa_cf"];
                    me.id_condicion_iva_ri = response.data.select[0]['id_condicion_iva_empresa_ri'];
                    me.facturacion_electronica = response.data.select[0]['facturacion_electronica'];
                    me.facturacion_electronica_limite_cf = response.data.select[0]['facturacion_electronica_limite_cf'];
                    me.informacion_detallada_abonos_lineas = response.data.select[0]['informacion_detallada_abonos_lineas'];

                    // Busco la imputacion de IVA del comprobante de Ventas
                    var url = me.ruta + "/tipo_comprobantes/get?id_tipo_comprobante="+me.id_tipo_comprobantes_ventas_facturas;
                    axios.get(url).then(function (response) {
                        me.imputacion_iva_ventas_facturas = response.data.get[0]["imputacion_iva"];
                    }).catch(function (error) {
                        console.log(error);
                        //alert(error);
                    });

                    //console.log(response);
                }).catch(function (error) {
                    console.log(error);
                    //alert(error);
                });
            },
        },
        mounted() {
            this.selectParametrosGenerales();
            this.selectEspecialidades();
            this.selectTarjetas();
            this.selectBancosPropios();
            this.selectTipoComprobantesBancos();
            this.selectEmpresaFacturacion();
            this.selectCondicion_IVA();
            this.selectTasa_IVA();

            this.listarCampos(1, this.busqueda);
        }
    }
</script>