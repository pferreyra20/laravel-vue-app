<template>
    <main class="c-main" style="background-image: url('assets/img/Fondo_Formularios.jpg');">
        <!-- Breadcrumb -->
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/"><b>Home</b></a></li>
            <li class="breadcrumb-item"><b>Pacientes</b></li>
        </ol>
        <!-- GRILLA Y BUSCADOR -->
        <div class="container-fluid" >
            <div class="card">
                <div class="card-header">
                    <button type="button" @click="abrirModal('insert_paciente')" title="Obtiene Nº de ficha faltante" class="btn btn-info" v-if="user_id_rol != 3">
                        <i class="cil-plus"></i>&nbsp;Nuevo
                    </button>
                    <button type="button" @click="impresion_general()" class="btn btn-info" title="impresion general" v-if="user_id_rol == 1">
                        <i class="cib-adobe-acrobat-reader"></i>&nbsp;Impresion general
                    </button>
                </div>
                <div class="card-body">
                    <div class="form-group row">
                        <div class="col-md-6">
                            <div class="input-group">
                                <input type="text" v-model="busqueda" @keyup.enter="listarCampos(1, busqueda)" class="form-control" placeholder="Texto a buscar">
                                <button type="submit" @click="listarCampos(1, busqueda)" class="btn btn-info"><i class="cil-search"></i> Buscar</button>
                            </div>
                        </div>
                    </div>
                    <table class="table table-responsive-lg table-striped table-lg">
                        <thead>
                            <tr>
                                <th>Ficha</th>
                                <th>DNI</th>
                                <th>Apellido</th>
                                <th>Nombre</th>
                                <th>Celular</th>
                                <th>Obra Social</th>
                                <th>Estado</th>
                                <th>Opciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="pacientes in arrayCampos" :key="pacientes.id">
                                <td v-text="pacientes.ficha"></td>
                                <td v-text="pacientes.dni"></td>
                                <td v-text="pacientes.apellido"></td>
                                <td v-text="pacientes.nombre"></td>
                                <td>
                                    <template v-if="pacientes.celular != '' && pacientes.celular != 'S/N'">
                                        <span v-text="pacientes.codigo_area + pacientes.celular"></span>
                                    </template>
                                    <template v-else>
                                        <span v-text="pacientes.celular"></span>
                                    </template>
                                </td>
                                <td v-text="pacientes.obra_social_descripcion"></td>
                                <template v-if="pacientes.activo == 1">
                                    <td>
                                        <span class="badge badge-success">ACTIVO</span>
                                    </td>
                                </template>
                                <template v-else>
                                    <td>
                                        <span class="badge badge-danger">INACTIVO</span>
                                    </td>
                                </template>
                                <td>
                                    <template v-if="user_id_rol != 3">
                                        <button type="button" @click="abrirModal('update_paciente', pacientes)" class="btn btn-success btn-md" title="Actualiza registro">
                                            <i class="cil-pencil"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger btn-md" @click="deleteCampos(pacientes.id, pacientes.nombre, pacientes.apellido, pacientes.dni)" title="Elimina registro">
                                            <i class="cil-trash"></i>
                                        </button>
                                        <div class="btn-group">
                                            <button class="btn btn-warning dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="cil-list-rich"></i>&nbsp;</button>
                                            <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 34px, 0px); top: 0px; left: 0px; will-change: transform;">
                                                <a class="dropdown-item" @click="abrirModal('historias_clinicas', pacientes)" style="color: #36A2EB;">
                                                    <span class="badge" style="background-color: #36A2EB; color: rgb(255, 255, 255);">
                                                        <i class="cil-header"></i>
                                                    </span>&nbsp;Visualiza/Agrega HC
                                                </a>
                                                <template v-if="general_tipo_sistema == 1">
                                                    <a class="dropdown-item" @click="abrirModal('update_ficha_quiropraxia', pacientes)" style="color: #FD963F;">
                                                        <span class="badge" style="background-color: #FD963F; color: rgb(255, 255, 255);">
                                                            <i class="cil-hospital"></i>
                                                        </span>&nbsp;Ficha quiropractica
                                                    </a>
                                                </template>
                                                <a class="dropdown-item" @click="enviaWhatsapp(pacientes.id, pacientes.codigo_area, pacientes.celular)" style="color: #00bb2d;" target="_blank">
                                                    <span class="badge" style="background-color: #00bb2d; color: rgb(255, 255, 255);">
                                                        <i class="cib-whatsapp"></i>
                                                    </span>&nbsp;WhatsApp
                                                </a>
                                            </div>
                                        </div>
                                    </template>
                                    <template v-else>
                                        <button type="button" @click="abrirModal('historias_clinicas', pacientes)" class="btn btn-md" title="Visualiza/Agrega HC" style="background-color: #36A2EB; color: rgb(255, 255, 255);">
                                            <i class="cil-header"></i>
                                        </button>
                                        <template v-if="general_tipo_sistema == 1">
                                            <button type="button" class="btn btn-md" @click="abrirModal('update_ficha_quiropraxia', pacientes)" title="Ficha quiropractica" style="background-color: #FD963F; color: rgb(255, 255, 255);">
                                                <i class="cil-hospital"></i>
                                            </button>
                                        </template>
                                        <button type="button" class="btn btn-md" @click="enviaWhatsapp(pacientes.id, pacientes.codigo_area, pacientes.celular)" title="WhatsApp" style="background-color: #00bb2d; color: rgb(255, 255, 255);">
                                            <i class="cib-whatsapp"></i>
                                        </button>
                                    </template>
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

        <!--MODAL DE INSERT Y UPDATE-->
        <div class="modal fade" tabindex="-1" :class="{'mostrar' : modal}" role="dialog" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true" id="modalInsertUpdate">
            <div class="modal-dialog" role="document" style="max-width: 90%; top: 25px;">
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

                        <form action="" method="post" enctype="multipart/form-data" class="form-horizontal" name="formPacientesInsertUpdate">
                            <div class="form-group row">
                                <label class="col-md-2 form-control-label" for="email-input">Ficha</label>
                                <div class="col-md-3">
                                    <template v-if="tipoAccion==1">
                                        <input type="number" v-model="ficha" class="form-control" placeholder="Ficha del paciente" min="1" max="99999999">
                                    </template>

                                    <template v-if="tipoAccion==2">
                                        <input type="number" v-model="ficha" class="form-control" readonly>
                                    </template>
                                </div>
                                <template v-if="tipoAccion==1">
                                    <div class="col-md-1">
                                        <button type="button" @click="getFichaPacienteFaltante()" class="btn btn-info" title="Asigna ficha faltante">
                                            <i class="cil-sync"></i>
                                        </button>
                                    </div>
                                </template>
                            </div>
                            <fieldset class="border p-1">
                                <legend class="w-auto" style="color: blue;"><strong>Datos Personales</strong></legend>
                                <div class="form-group row">
                                    <label class="col-md-2 form-control-label" for="email-input">&nbsp;&nbsp;DNI</label>
                                    <div class="col-md-3">
                                        <input type="number" v-model="dni" class="form-control" placeholder="DNI del paciente" min="1" max="99999999">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-2 form-control-label" for="email-input">&nbsp;&nbsp;Apellido</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="apellido" class="form-control" placeholder="Apellido del paciente" maxlength="100">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-2 form-control-label" for="email-input">&nbsp;&nbsp;Nombre</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="nombre" class="form-control" placeholder="Nombre del paciente" maxlength="100">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-2 form-control-label">&nbsp;&nbsp;Fecha de nacimiento</label>
                                    <div class="col-md-2">
                                        <date-picker 
                                            input-class="form-control" 
                                            v-model="fecha_nacimiento" 
                                            valueType = "format"
                                            :formatter="momentFormat">
                                        </date-picker>
                                    </div>

                                    <template v-if="tipoAccion==2">
                                        <div class="col-md-2"></div>
                                        <label class="col-md-2 form-control-label">Fecha de alta al sistema</label>
                                        <div class="col-md-2">
                                            <input type="text" v-model="fecha_alta" class="form-control" readonly>
                                        </div>
                                    </template>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-2 form-control-label">&nbsp;&nbsp;Pais</label>
                                    <div class="col-md-3">
                                        <select class="form-control" v-model="id_pais">
                                            <option value="0" disabled>Selecciones el pais</option>
                                            <option v-for="paises in arrayPaises" :key="paises.id" :value="paises.id" v-text="paises.descripcion"></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row" v-if="id_pais==parametro_id_pais_argentina">
                                    <label class="col-md-2 form-control-label">&nbsp;&nbsp;Localidad</label>
                                    <div class="col-md-9">
                                        <v-select
                                            :components = "{OpenIndicator, Deselect}"
                                            @search = "selectLocalidades"
                                            label = "descripcion"
                                            :options = "arrayLocalidades"
                                            :filterable = "false"
                                            placeholder = "Buscar Localidades"
                                            @input = "getDatosLocalidad"
                                            :autoscroll = "true"
                                            v-model="localidad"> 
                                            <div slot="no-options">Lo sentimos, no hay opciones de coincidencia.</div>
                                        </v-select>
                                    </div>        
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-2 form-control-label" for="email-input">&nbsp;&nbsp;Domicilio</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="domicilio" class="form-control" placeholder="Domicilio del paciente" maxlength="100">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-2 col-form-label">&nbsp;&nbsp;Genero</label>
                                    <div class="col-md-9 col-form-label">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" v-model="genero" value="1">
                                            <label class="form-check-label">MASCULINO</label>
                                            <label class="col-md-1"></label>
                                            <input class="form-check-input" type="radio" v-model="genero" value="2">
                                            <label class="form-check-label">FEMENINO</label>
                                            <label class="col-md-1"></label>
                                            <input class="form-check-input" type="radio" v-model="genero" value="3">
                                            <label class="form-check-label">OTROS</label>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="form-group row">
                                    <label class="col-md-2 form-control-label" for="email-input">&nbsp;&nbsp;E-Mail</label>
                                    <div class="col-md-8">
                                        <input type="email" v-model="e_mail" class="form-control" placeholder="" maxlength="50">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-2 form-control-label">&nbsp;&nbsp;Celular</label>
                                    <div class="col-md-2">
                                        <select class="form-control" v-model="id_pais_codigo_area">
                                            <option value="0" disabled>Selecciones el pais</option>
                                            <option v-for="paisesCodigoArea in arrayPaisesCodigoArea" :key="paisesCodigoArea.id" :value="paisesCodigoArea.id" v-text="paisesCodigoArea.descripcion_codigo_area"></option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" v-model="celular" class="form-control" placeholder="Codigo de area sin el 0, Nº sin el 15" maxlength="50" >
                                    </div>
                                    <template v-if="parametro_whatsapp == 1">
                                        <label class="col-md-1 form-control-label">Titular Linea</label>
                                        <div class="col-md-1">
                                            <select class="form-control" v-model="whatsapp_titular">
                                                <option value="1">SI</option>
                                                <option value="2">NO</option>
                                            </select>
                                        </div>
                                        <!--<div class="col-md-3" v-if="tipoAccion==2">
                                            <button type="button" class="btn btn-md" @click="actualizaAgendaWhatsapp()" style="background-color: #00bb2d; color: rgb(255, 255, 255);">
                                                <i class="cib-whatsapp"></i>&nbsp; Actualiza Agenda &nbsp;
                                            </button>
                                        </div>-->
                                    </template>
                                </div>
                                <div class="form-group row" v-if="parametro_whatsapp == 1">
                                    
                                    
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-2 form-control-label" for="email-input">&nbsp;&nbsp;Telefono</label>
                                    <div class="col-md-3">
                                        <input type="text" v-model="telefono" class="form-control" placeholder="Telefono Fijo" maxlength="50" >
                                    </div>
                                </div>
                            </fieldset>
                            <br>
                            <fieldset class="border p-1">
                                <legend class="w-auto" style="color: blue;"><strong>Obra Social</strong></legend>
                                <div class="form-group row">
                                    <label class="col-md-2 form-control-label">&nbsp;&nbsp;Principal</label>
                                    <div class="col-md-5">
                                        <select class="form-control" v-model="id_obra_social_1">
                                            <option value="0" disabled>Seleccione la Obra Social</option>
                                            <option v-for="obrasocial1 in arrayObraSocial1" :key="obrasocial1.id" :value="obrasocial1.id" v-text="obrasocial1.descripcion"></option>
                                        </select>
                                    </div>
                                    <label class="col-md-5 form-control-label" v-text="leyenda_obra_social_1" v-if="leyenda_obra_social_1 != ''" style="color: red; font-weight: bold;"></label>
                                </div>
                                <div class="form-group row" v-if="id_obra_social_1 != id_obra_social_particular">
                                    <label class="col-md-2 form-control-label" for="email-input">&nbsp;&nbsp;Numero de Afiliado</label>
                                    <div class="col-md-4">
                                        <input type="text" v-model="nro_afiliado_1" class="form-control" placeholder="Nº de afiliado de la obra social" maxlength="50" >
                                    </div>

                                    <label class="col-md-1 form-control-label" for="email-input">Plan</label>
                                    <div class="col-md-4">
                                        <input type="text" v-model="nro_plan_1" class="form-control" placeholder="Plan de la obra social" maxlength="50" >
                                    </div>
                                </div>
                                <hr>
                                <div class="form-group row">
                                    <label class="col-md-2 form-control-label">&nbsp;&nbsp;Alternativa</label>
                                    <div class="col-md-5">
                                        <select class="form-control" v-model="id_obra_social_2">
                                            <option value="0" disabled>Seleccione la Obra Social</option>
                                            <option v-for="obrasocial2 in arrayObraSocial2" :key="obrasocial2.id" :value="obrasocial2.id" v-text="obrasocial2.descripcion"></option>
                                        </select>
                                    </div>
                                    <label class="col-md-5 form-control-label" v-text="leyenda_obra_social_2" v-if="leyenda_obra_social_2 != ''" style="color: red; font-weight: bold;"></label>
                                </div>
                                <div class="form-group row" v-if="id_obra_social_2 != id_obra_social_particular">
                                    <label class="col-md-2 form-control-label" for="email-input">&nbsp;&nbsp;Numero de Afiliado</label>
                                    <div class="col-md-4">
                                        <input type="text" v-model="nro_afiliado_2" class="form-control" placeholder="Nº de afiliado de la obra social" maxlength="50" >
                                    </div>

                                    <label class="col-md-1 form-control-label" for="email-input">Plan</label>
                                    <div class="col-md-4">
                                        <input type="text" v-model="nro_plan_2" class="form-control" placeholder="Plan de la obra social" maxlength="50" >
                                    </div>
                                </div>
                            </fieldset>
                            <br>
                            <template v-if="arrayPacientesACargo.length == 0">
                                <fieldset class="border p-1">
                                    <legend class="w-auto" style="color: blue;"><strong>Paciente Responsable</strong></legend>
                                    <div class="form-group row">
                                        <label class="col-md-2 form-control-label"></label>
                                        <div class="col-md-1">
                                            <select class="form-control" v-model="paciente_suma">
                                                <option value="1">SI</option>
                                                <option value="2">NO</option>
                                            </select>
                                        </div>
                                        <template v-if="paciente_suma == 1">
                                            <div class="col-md-6">
                                                <v-select
                                                    :components = "{OpenIndicator, Deselect}"
                                                    @search = "selectPacientesSuma"
                                                    label = "paciente"
                                                    :options = "arrayPacientesSuma"
                                                    :filterable = "false"
                                                    placeholder = "Buscar Paciente a cargo"
                                                    @input = "getDatosPacienteSuma"
                                                    :autoscroll = "true"
                                                    v-model = "paciente_suma_nombre"> 
                                                    <div slot="no-options">Lo sentimos, no hay opciones de coincidencia.</div>
                                                </v-select>
                                            </div>
                                        </template>
                                    </div> 
                                </fieldset>
                            </template>
                            <template v-else>
                                <fieldset class="border p-1">
                                    <legend class="w-auto" style="color: blue;"><strong>Pacientes a Cargo</strong></legend>
                                    <div class="form-group row">
                                        <div class="col-md-2"></div>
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
                                </fieldset>
                            </template>
                            <br>
                            <fieldset class="border p-1">
                                <legend class="w-auto" style="color: blue;"><strong>Datos impositivos</strong></legend>
                                <div class="form-group row">
                                    <label class="col-md-2 form-control-label">&nbsp;&nbsp;Condicion de IVA</label>
                                    <div class="col-md-6">
                                        <select class="form-control" v-model="id_condicion_iva_empresa">
                                            <option value="0" disabled>Seleccione la Condicion de IVA</option>
                                            <option v-for="condicion_iva in arrayCondicionIVA" :key="condicion_iva.id" :value="condicion_iva.id" v-text="condicion_iva.descripcion"></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row" v-if="id_condicion_iva_empresa != id_condicion_iva_cf">
                                    <label class="col-md-2 form-control-label">&nbsp;&nbsp;CUIT</label>
                                    <div class="col-md-4">
                                        <input type="text" v-model="cuit" class="form-control" placeholder="CUIT" maxlength="11">
                                    </div>
                                </div>     
                            </fieldset>
                            <br>
                            <fieldset class="border p-1">
                                <legend class="w-auto" style="color: blue;"><strong>Datos Varios</strong></legend>
                                <div class="form-group row">
                                    <label class="col-md-2 form-control-label">&nbsp;&nbsp;Profesional de Cabecera</label>
                                    <div class="col-md-5">
                                        <select class="form-control" v-model="id_medico_cabecera">
                                            <option value="0" disabled>Seleccione el profesional</option>
                                            <option v-for="medicos in arrayMedicos" :key="medicos.id" :value="medicos.id" v-text="medicos.nombre"></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-2 form-control-label">&nbsp;&nbsp;Profesion</label>
                                    <div class="col-md-3">
                                        <select class="form-control" v-model="id_paciente_profesion">
                                            <option value="0" disabled>Selecciones la profesion</option>
                                            <option v-for="profesiones in arrayProfesiones" :key="profesiones.id" :value="profesiones.id" v-text="profesiones.descripcion"></option>
                                        </select>
                                    </div>

                                    <label class="col-md-2 form-control-label">Recomendacion</label>
                                    <div class="col-md-4">
                                        <select class="form-control" v-model="id_paciente_recomendacion">
                                            <option value="0" disabled>Selecciones la recomendacion</option>
                                            <option v-for="recomendaciones in arrayRecomendaciones" :key="recomendaciones.id" :value="recomendaciones.id" v-text="recomendaciones.descripcion"></option>
                                        </select>
                                    </div>
                                </div>
                                <div v-if="tipoAccion==2" class="form-group row">
                                    <label class="col-md-2 form-control-label" >&nbsp;&nbsp;Activo</label>
                                    <div class="col-md-2">
                                        <select class="form-control" v-model="activo">
                                            <option value="1">Activo</option>
                                            <option value="2">Inactivo</option>
                                        </select>
                                    </div>
                                    <template v-if="activo==1 && parametro_portal_pacientes==1">
                                        <div class="col-md-1"></div>
                                        <label class="col-md-2 form-control-label" >Activo en portal web</label>
                                        <div class="col-md-1">
                                            <select class="form-control" v-model="activo_web">
                                                <option value="1">Si</option>
                                                <option value="2">No</option>
                                            </select>
                                        </div>
                                    </template>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-2 form-control-label">&nbsp;&nbsp;Observación medica</label>
                                    <div class="col-md-9">
                                        <textarea class="col-md-12" placeholder="Obervacion a tener en cuenta" v-model="observacion"></textarea>
                                    </div>
                                </div>
                            </fieldset>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" v-if="tipoAccion==1" class="btn btn-success" @click="insertCampos()">
                            <i class="cil-check-alt"></i>&nbsp;Guardar
                        </button>
                        <button type="button" v-if="tipoAccion==2" class="btn btn-success" @click="updateCampos()">
                            <i class="cil-sync"></i>&nbsp;Actualizar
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

        <!--UPDATE FICHA QUIROPRAXIA-->
        <div class="modal fade" tabindex="-1" :class="{'mostrar' : modalFichaQuiropraxia}" role="dialog" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true" id="modalInsertUpdateFichaQuiropraxia">
            <div class="modal-dialog" role="document" style="max-width: 90%; top: 25px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" v-text="tituloModalFichaQuiropraxia"></h4>
                        <button type="button" class="close" @click="cerrarModal('ficha_quiropraxia')" aria-label="Close" style="color: rgb(255, 255, 255);">
                            <span aria-hidden="true"><i class="cil-x"></i></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div v-show="error" class="alert alert-danger">
                            <ul>
                                <div v-for="error in errors" :key="error" v-text="error"></div>
                            </ul>
                        </div>

                        <form action="" method="post" enctype="multipart/form-data" class="form-horizontal" name="formQuiropraxiaUpdate">
                            <div class="form-group row">
                                <div class="col-md-4"></div>
                                <h3>HISTORIAL DE SALUD</h3> 
                            </div>
                            <div class="form-group row">
                                <label class="col-md-1 form-control-label" ><strong>Nacimiento</strong></label>
                                <div class="col-md-2">
                                    <div class="radio" id="radioNacimiento">
                                        <label>
                                            <input type="radio" v-model="quiropraxia_nacimiento" value="0">
                                            Natural
                                        </label>
                                        <label></label>
                                        <label> - </label>
                                        <label></label>
                                        <label>
                                            <input type="radio" v-model="quiropraxia_nacimiento" value="1">
                                            Cesaria
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                        <input type="text" v-model="quiropraxia_nacimiento_descripcion" class="form-control"  maxlength="50" >
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-3 form-control-label" ><strong>¿Tuvo accidentes, caídas, golpes?</strong></label>
                                <div class="col-md-2">
                                    <div class="radio" id="radioAccidente">
                                        <label>
                                            <input type="radio" v-model="quiropraxia_accidentes" value="1">
                                            Si
                                        </label>
                                        <label></label>
                                        <label> - </label>
                                        <label></label>
                                        <label>
                                            <input type="radio" v-model="quiropraxia_accidentes" value="0">
                                            No
                                        </label>
                                    </div>
                                </div>
                                <template v-if="quiropraxia_accidentes == 1">
                                    <div class="col-md-6">
                                            <input type="text" v-model="quiropraxia_accidentes_descripcion" class="form-control"  maxlength="50" >
                                    </div>
                                </template>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-4 form-control-label" ><strong>¿Sientes estrés físico, mental o emocional?</strong></label>
                                <div class="col-md-2">
                                    <div class="radio" id="radioEstres">
                                        <label>
                                            <input type="radio" v-model="quiropraxia_estres" value="1">
                                            Si
                                        </label>
                                        <label></label>
                                        <label> - </label>
                                        <label></label>
                                        <label>
                                            <input type="radio" v-model="quiropraxia_estres" value="0">
                                            No
                                        </label>
                                    </div>
                                </div>
                                <template v-if="quiropraxia_estres == 1">
                                    <div class="col-md-6">
                                            <input type="text" v-model="quiropraxia_estres_descripcion" class="form-control"  maxlength="50" >
                                    </div>
                                </template>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-2 form-control-label" ><strong>¿Como duerme?</strong></label>
                                <div class="col-md-4">
                                    <div class="radio" id="radioDormir">
                                        <label>
                                            <input type="radio" v-model="quiropraxia_dormir" value="0">
                                            Boca arriba
                                        </label>
                                        <label></label>
                                        <label> - </label>
                                        <label></label>
                                        <label>
                                            <input type="radio" v-model="quiropraxia_dormir" value="1">
                                            De costado
                                        </label>
                                        <label></label>
                                        <label> - </label>
                                        <label></label>
                                        <label>
                                            <input type="radio" v-model="quiropraxia_dormir" value="2">
                                            Boca abajo
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                        <input type="text" v-model="quiropraxia_dormir_descripcion" class="form-control"  maxlength="50" >
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-2 form-control-label" ><strong>¿Se realizó cirugía?</strong></label>
                                <div class="col-md-2">
                                    <div class="radio" id="radioCirugia">
                                        <label>
                                            <input type="radio" v-model="quiropraxia_cirugia" value="1">
                                            Si
                                        </label>
                                        <label></label>
                                        <label> - </label>
                                        <label></label>
                                        <label>
                                            <input type="radio" v-model="quiropraxia_cirugia" value="0">
                                            No
                                        </label>
                                    </div>
                                </div>
                                <template v-if="quiropraxia_cirugia == 1">
                                    <div class="col-md-6">
                                            <input type="text" v-model="quiropraxia_cirugia_descripcion" class="form-control"  maxlength="50" >
                                    </div>
                                </template>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-3 form-control-label" ><strong>¿Se realizó alguna vez Quiropráxia?</strong></label>
                                <div class="col-md-2">
                                    <div class="radio" id="radioQuiropraxia">
                                        <label>
                                            <input type="radio" v-model="quiropraxia_quiropraxia" value="1">
                                            Si
                                        </label>
                                        <label></label>
                                        <label> - </label>
                                        <label></label>
                                        <label>
                                            <input type="radio" v-model="quiropraxia_quiropraxia" value="0">
                                            No
                                        </label>
                                    </div>
                                </div>
                                <template v-if="quiropraxia_quiropraxia == 1">
                                    <label class="col-md-2 form-control-label" ><strong>¿Con Quien?</strong></label>
                                    <div class="col-md-5">
                                            <input type="text" v-model="quiropraxia_quiropraxia_descripcion" class="form-control"  maxlength="50" >
                                    </div>
                                </template>
                            </div>
                            <hr>
                            <div class="form-group row">
                                <div class="col-md-1"></div>
                                <h3>MARQUE SI TIENE O TUVO ALGUNO DE LOS SIGUIENTES PROBLEMAS</h3> 
                            </div>
                            <div class="form-group row">
                                <div class="col-md-3">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" v-model="quiropraxia_dolor_hombros">
                                            Dolor entre los hombros
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-1"></div>
                                <div class="col-md-3">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" v-model="quiropraxia_dolor_brazo">
                                            Dolor de brazo
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-1"></div>
                                <div class="col-md-3">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" v-model="quiropraxia_accidente_cerebrovascular">
                                            Accidente cerebro - vascular
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-3">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" v-model="quiropraxia_restriccion_movimientos">
                                            Restriccion de movimientos
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-1"></div>
                                <div class="col-md-3">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" v-model="quiropraxia_nerviosismo">
                                            Nerviosismo
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-1"></div>
                                <div class="col-md-3">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" v-model="quiropraxia_difucultad_audicion">
                                            Dificuldad de audicion
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-3">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" v-model="quiropraxia_dolor_cabeza">
                                            Dolores de cabeza
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-1"></div>
                                <div class="col-md-3">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" v-model="quiropraxia_dolor_pecho">
                                            Dolores de pecho
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-1"></div>
                                <div class="col-md-3">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" v-model="quiropraxia_molestias_mestruales">
                                            Molestias mestruales
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-3">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" v-model="quiropraxia_dolor_cuello">
                                            Dolores de cuello
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-1"></div>
                                <div class="col-md-3">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" v-model="quiropraxia_enfermedad_cardiaca">
                                            Enfermadad cardiaca
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-1"></div>
                                <div class="col-md-3">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" v-model="quiropraxia_dolor_lumbar">
                                            Dolor de lumbar
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-3">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" v-model="quiropraxia_nauseas">
                                            Nauseas y vomitos frecuentes
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-1"></div>
                                <div class="col-md-3">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" v-model="quiropraxia_debilidad_muscular">
                                            Debilidad muscular
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-1"></div>
                                <div class="col-md-3">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" v-model="quiropraxia_problemas_caminar">
                                            Problemas al caminar
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-3">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" v-model="quiropraxia_ciatica">
                                            Ciática
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-1"></div>
                                <div class="col-md-3">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" v-model="quiropraxia_convulsiones">
                                            Convulsiones
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-1"></div>
                                <div class="col-md-3">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" v-model="quiropraxia_hormigueo_extremidades">
                                            Hormigueo en extremidades
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-3">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" v-model="quiropraxia_mal_humor">
                                            Mal humor
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-1"></div>
                                <div class="col-md-3">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" v-model="quiropraxia_descanso_inadecuado">
                                            Descanso inadecuado
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-1"></div>
                                <div class="col-md-3">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" v-model="quiropraxia_mareo_vertigo">
                                            Mareo - vértigo
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-3">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" v-model="quiropraxia_cancer">
                                            Cancer
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-1"></div>
                                <div class="col-md-3">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" v-model="quiropraxia_cansancio">
                                            Cansancio
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-1"></div>
                                <div class="col-md-3">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" v-model="quiropraxia_contractura_muscular">
                                            Contractura muscular
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" @click="updateCamposFichaQuiropraxia()">
                            <i class="cil-sync"></i>&nbsp;Actualizar
                        </button>
                        <button type="button" class="btn btn-danger" @click="cerrarModal('ficha_quiropraxia')">
                            <i class="cil-x"></i>&nbsp;Cerrar
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <!--GRILLA DE HISTORIAS CLINICAS -->
        <div class="modal fade" tabindex="-1" :class="{'mostrar' : modal_hc==1}" role="dialog" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true" id="modalHistoriaClinica">
            <div class="modal-dialog" role="document" style="max-width: 90%; top: 25px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" v-text="tituloModal_hc"></h5>
                        <button type="button" class="close" @click="cerrarModal('historias_clinicas')" aria-label="Close" style="color: rgb(255, 255, 255);">
                            <span aria-hidden="true"><i class="cil-x"></i></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- GRILLA -->
                        <div class="container-fluid">
                            <div class="card">
                                <div class="card-header">
                                    <button type="button" @click="abrirModal('historias_clinicas_insert')" class="btn btn-info">
                                        <i class="cil-plus"></i>&nbsp;Nuevo
                                    </button>&nbsp;
                                    <label class="col-md-10"><strong v-text="ultimo_turno_hc"></strong></label>
                                    <br>
                                    <template v-if="observacion_paciente_hc != ''">
                                        <hr>
                                        <div class="form-group row">
                                            <label class="col-md-1 form-control-label">Observación</label>
                                            <div class="col-md-10">
                                                <textarea class="col-md-12" v-model="observacion_paciente_hc" readonly></textarea>
                                            </div>
                                        </div>
                                    </template>
                                    <br>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model="visualizacion_hc" value="1">
                                        <label class="form-check-label"><b>Grilla</b></label>
                                        <label class="col-md-1"></label>
                                        <input class="form-check-input" type="radio" v-model="visualizacion_hc" value="2">
                                        <label class="form-check-label"><b>Texto</b></label>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <template v-if="visualizacion_hc == 1">
                                        <table class="table table-responsive-sm table-striped table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Fecha</th>
                                                    <th>Descripcion</th>
                                                    <th>Opciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(historiasclinicas, index) in arrayCampos_hc" :key="historiasclinicas.id">
                                                    <td v-text="historiasclinicas.fecha"></td>
                                                    <td v-text="historiasclinicas.descripcion"></td>
                                                    <td>
                                                        <button type="button" @click="abrirModal('historias_clinicas_visualiza', historiasclinicas)" class="btn btn-info btn-sm" title="Visualizar Historia clinica">
                                                            <i class="cil-info"></i>
                                                        </button>
                                                        <button type="button" @click="copiaHistoriaClinica(historiasclinicas)" class="btn btn-warning btn-sm" title="Copia registro">
                                                            <i class="cil-copy"></i>
                                                        </button>
                                                        <button type="button" @click="impresionHC('individual', historiasclinicas.id)" class="btn btn-primary btn-sm" title="Impresion">
                                                            <i class="cib-adobe-acrobat-reader"></i>
                                                        </button>
                                                        <template v-if="parametro_portal_pacientes == 1">
                                                            <button @click="habilitaDesabilitaWebHistoriaClinica(historiasclinicas.id, historiasclinicas.portal_paciente, index)" type="button" class="btn btn-success btn-sm" title="Registro Visualizado en el portal de paciente" v-if="historiasclinicas.portal_paciente == 1">
                                                                <i class="cil-check-alt"></i>
                                                            </button>
                                                            <button @click="habilitaDesabilitaWebHistoriaClinica(historiasclinicas.id, historiasclinicas.portal_paciente, index)" type="button" class="btn btn-danger btn-sm" title="Registro NO Visualizado en el portal de paciente" v-else>
                                                                <i class="cil-x"></i>
                                                            </button>
                                                        </template>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <nav>
                                            <ul class="pagination">
                                                <li class="page-item" v-if="pagination_hc.current_page > 1">
                                                    <a class="page-link" href="#" @click.prevent="cambiarPagina_hc(pagination_hc.current_page - 1, id_paciente_hc)">Ant</a>
                                                </li>
                                                <li class="page-item" v-for="page in pagesNumber_hc" :key="page" :class="[page == isActived_hc ? 'active' : '']">
                                                    <a class="page-link" href="#" @click.prevent="cambiarPagina_hc(page, id_paciente_hc)" v-text="page"></a>
                                                </li>
                                                <li class="page-item" v-if="pagination_hc.current_page < pagination_hc.last_page">
                                                    <a class="page-link" href="#" @click.prevent="cambiarPagina_hc(pagination_hc.current_page + 1, id_paciente_hc)">Sig</a>
                                                </li>
                                            </ul>
                                        </nav>
                                    </template>
                                    <template v-else>
                                        <div class="form-group row">
                                            <textarea class="col-md-12" v-model="texto_hc"  rows="30" readonly></textarea>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" @click="impresionHC('general', 0)" v-if="visualizacion_hc == 2">
                            <i class="cib-adobe-acrobat-reader"></i>&nbsp;Impresión
                        </button>
                        <button type="button" class="btn btn-danger" @click="cerrarModal('historias_clinicas')">
                            <i class="cil-x"></i>&nbsp;Cerrar
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        
        <!--MODAL DE INSERT Y SELECT HISTORIA CLINICA-->
        <div class="modal fade" tabindex="-1" :class="{'mostrar' : modal_hc==2}" role="dialog" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true" id="modalInsertUpdateHistoriaClinica">
            <div class="modal-dialog" role="document" style="max-width: 90%; top: 25px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" v-text="tituloModal_hc"></h4>
                        <button type="button" class="close" @click="cerrarModal('historicas_clinicas_abm_pregunta')" aria-label="Close" style="color: rgb(255, 255, 255);" v-if="tipoAccion_hc==1">
                            <span aria-hidden="true"><i class="cil-x"></i></span>
                        </button>
                        <button type="button" class="close" @click="cerrarModal('historicas_clinicas_abm')" aria-label="Close" style="color: rgb(255, 255, 255);" v-if="tipoAccion_hc==2">
                            <span aria-hidden="true"><i class="cil-x"></i></span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <div v-show="error" class="alert alert-danger">
                            <ul>
                                <div v-for="error in errors" :key="error" v-text="error"></div>
                            </ul>
                        </div>

                        <form action="" method="post" enctype="multipart/form-data" class="form-horizontal" name="formHistoriaClinicaInsertUpdate">
                            <div class="form-group row" v-if="tipoAccion_hc==1">
                                <label class="col-md-1 form-control-label">Fecha</label>
                                <div class="col-md-2">
                                    <date-picker 
                                        input-class="form-control" 
                                        v-model="fecha_hc" 
                                        valueType = "format"
                                        :formatter="momentFormat">
                                    </date-picker>
                                </div>
                            </div>
                            <div class="form-group row" v-if="tipoAccion_hc==2">
                                <label class="col-md-1 form-control-label">Fecha</label>
                                <div class="col-md-2">
                                    <input type="text" v-model="fecha_hc" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-1 form-control-label">Descripcion</label>
                                <div class="col-md-5" v-if="tipoAccion_hc==1">
                                    <input type="text" v-model="descripcion_hc" class="form-control" placeholder="Descripcion de la Historia Clinica" maxlength="50" >
                                </div>
                                <div class="col-md-5" v-if="tipoAccion_hc==2">
                                    <input type="text" v-model="descripcion_hc" class="form-control" maxlength="50" readonly>
                                </div>
                            </div>
                            <div class="form-group row" v-if="id_turnos_lineas_hc != 0">
                                <label class="col-md-1 form-control-label">Turno</label>
                                <div class="col-md-11">
                                    <input type="text" v-model="turnos_lineas_hc" class="form-control" readonly>
                                </div>
                            </div>

                            <div class="row">
                                <!-- TECNICAS/RUTINAS QUIROPRACTICAS -->
                                <template v-if="general_tipo_sistema == 1">
                                    <div class="col-md-6">
                                        <template v-if="tipoAccion_hc==1">
                                            <div class="form-group row">
                                                <label class="col-md-2 form-control-label" >Tecnica</label>
                                                <div class="col-md-8">
                                                    <select class="form-control" v-model="id_tecnicashc" id="selectIdTecnicasHC">
                                                        <option value="0" disabled>Seleccione la tecnica</option>
                                                        <option v-for="tecnicasHC in arrayTecnicasHC" :key="tecnicasHC.id" :value="tecnicasHC.id" v-text="tecnicasHC.descripcion"></option>
                                                    </select>
                                                </div>
                                                <div class="col-md-1">
                                                    <button type="button" @click="getTecnicasHC()" class="btn btn-success"><i class="cil-plus"></i></button>
                                                </div>
                                            </div>
                                        </template>
                                        <template v-if="arrayTecnicasHC_Linea.length > 0">
                                            <table class="table table-responsive-sm table-striped table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>Tecnica</th>
                                                        <template v-if="tipoAccion_hc==1">
                                                            <th>Opciones</th>
                                                        </template>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(TecnicasHC_Linea,index) in arrayTecnicasHC_Linea" :key="TecnicasHC_Linea.id">
                                                        <td v-text="TecnicasHC_Linea.descripcion_historia_clinica_tecnica"></td> 
                                                        <template v-if="tipoAccion_hc==1">
                                                            <td>
                                                                <button @click="dropTecnicasHC(index)" type="button" class="btn btn-danger btn-sm">
                                                                    <i class="cil-trash"></i>
                                                                </button>
                                                            </td>
                                                        </template>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <hr>
                                        </template>
                                    </div>        
                                    <!-- CONCEPTOS CUANDO ES QUIROPRAXIA (SINO VA ABAJO OCUPANDO TODA LA PANTALLA) -->
                                    <div class="col-md-6">
                                        <template v-if="tipoAccion_hc==1">
                                            <div class="form-group row">
                                                <label class="col-md-2 form-control-label" >Listados</label>
                                                <div class="col-md-8">
                                                    <select class="form-control" v-model="id_conceptoshc" id="selectIdConceptosHC">
                                                        <option value="0" disabled>Seleccione el listado</option>
                                                        <option v-for="conceptosHC in arrayConceptosHC" :key="conceptosHC.id" :value="conceptosHC.id" v-text="conceptosHC.descripcion"></option>
                                                    </select>
                                                </div>
                                                <div class="col-md-1">
                                                    <button type="button" @click="getConceptosHC()" class="btn btn-success"><i class="cil-plus"></i></button>
                                                </div>
                                            </div>
                                        </template>
                                        <template v-if="arrayConceptosHC_Linea.length > 0">
                                            <table class="table table-responsive-sm table-striped table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>Listado</th>
                                                        <th>Nota</th>
                                                        <th>Opciones</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(ConceptosHC_Linea,index) in arrayConceptosHC_Linea" :key="ConceptosHC_Linea.id">
                                                        <td v-text="ConceptosHC_Linea.descripcion_historia_clinica_concepto"></td> 
                                                        <template v-if="tipoAccion_hc==1">
                                                            <td>
                                                                <input type="text" v-model="ConceptosHC_Linea.nota" class="form-control" placeholder="" v-if="ConceptosHC_Linea.tipo_historia_clinica_concepto == 2">
                                                            </td>
                                                        </template>
                                                        <template v-else>
                                                            <td v-text="ConceptosHC_Linea.nota" v-if="ConceptosHC_Linea.tipo_historia_clinica_concepto == 2"></td> 
                                                            <td v-else></td> 
                                                        </template>
                                                        <td>
                                                            <button type="button" @click="abrirModal('conceptos_hc', ConceptosHC_Linea, index)" class="btn btn-success btn-sm" title="Detalle">
                                                                <template v-if="tipoAccion_hc==1">
                                                                    <i class="cil-pencil"></i>
                                                                </template>
                                                                <template v-if="tipoAccion_hc==2">
                                                                    <i class="cil-info"></i>
                                                                </template>
                                                            </button>
                                                            <template v-if="tipoAccion_hc==1">
                                                                <button @click="dropConceptosHC(index)" type="button" class="btn btn-danger btn-sm">
                                                                    <i class="cil-trash"></i>
                                                                </button>
                                                            </template>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <hr>
                                        </template>
                                    </div>
                                </template>
                            </div>

                            <!-- CONCEPTOS CUANDO EL TIPO DE SISTEMA ES GENERAL -->
                            <template v-if="general_tipo_sistema == 2">
                                <template v-if="tipoAccion_hc==1">
                                    <div class="form-group row">
                                        <label class="col-md-1 form-control-label" >Conceptos</label>
                                        <div class="col-md-5">
                                            <select class="form-control" v-model="id_conceptoshc" id="selectIdConceptosHC">
                                                <option value="0" disabled>Seleccione el concepto</option>
                                                <option v-for="conceptosHC in arrayConceptosHC" :key="conceptosHC.id" :value="conceptosHC.id" v-text="conceptosHC.descripcion"></option>
                                            </select>
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" @click="getConceptosHC()" class="btn btn-success"><i class="cil-plus"></i></button>
                                        </div>
                                    </div>
                                </template>
                                <template v-if="arrayConceptosHC_Linea.length > 0">
                                    <table class="table table-responsive-sm table-striped table-sm">
                                        <thead>
                                            <tr>
                                                <th>Concepto</th>
                                                <th>Nota</th>
                                                <th>Opciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(ConceptosHC_Linea,index) in arrayConceptosHC_Linea" :key="ConceptosHC_Linea.id">
                                                <td v-text="ConceptosHC_Linea.descripcion_historia_clinica_concepto"></td> 
                                                <template v-if="tipoAccion_hc==1">
                                                    <td>
                                                        <input type="text" v-model="ConceptosHC_Linea.nota" class="form-control" placeholder="" v-if="ConceptosHC_Linea.tipo_historia_clinica_concepto == 2">
                                                    </td>
                                                </template>
                                                <template v-else>
                                                    <td v-text="ConceptosHC_Linea.nota" v-if="ConceptosHC_Linea.tipo_historia_clinica_concepto == 2"></td> 
                                                    <td v-else></td> 
                                                </template>
                                                <td>
                                                    <button type="button" @click="abrirModal('conceptos_hc', ConceptosHC_Linea, index)" class="btn btn-success btn-sm" title="Detalle">
                                                        <template v-if="tipoAccion_hc==1">
                                                            <i class="cil-pencil"></i>
                                                        </template>
                                                        <template v-if="tipoAccion_hc==2">
                                                            <i class="cil-info"></i>
                                                        </template>
                                                    </button>
                                                    <template v-if="tipoAccion_hc==1">
                                                        <button @click="dropConceptosHC(index)" type="button" class="btn btn-danger btn-sm">
                                                            <i class="cil-trash"></i>
                                                        </button>
                                                    </template>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <hr>
                                </template>
                            </template>

                            <!-- TECNICAS/RUTINAS CUANDO EL TIPO DE SISTEMA ES KINESIOLOGIA -->
                            <div class="row">
                                <template v-if="general_tipo_sistema == 3">
                                    <div class="col-md-6">
                                        <template v-if="tipoAccion_hc==1">
                                            <div class="form-group row">
                                                <label class="col-md-2 form-control-label" >Etapa</label>
                                                <div class="col-md-8">
                                                    <select class="form-control" id="selectIdTecnicasEtapaHC" v-model="id_historia_clinica_tecnica_etapa_tecnicashc" v-on:change="selectTecnicasHC(2)">
                                                        <option value="0" disabled>Seleccione la Etapa</option>
                                                        <option v-for="tecnicasEtapasHC in arrayHCTecnicasEtapas" :key="tecnicasEtapasHC.id" :value="tecnicasEtapasHC.id" v-text="tecnicasEtapasHC.descripcion">
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-md-2 form-control-label" >Rutinas</label>
                                                <div class="col-md-8">
                                                    <select class="form-control" v-model="id_tecnicashc" id="selectIdTecnicasHC">
                                                        <option value="0" disabled>Seleccione la rutina</option>
                                                        <option v-for="tecnicasHC in arrayTecnicasHC" :key="tecnicasHC.id" :value="tecnicasHC.id" v-text="tecnicasHC.descripcion">
                                                        </option>
                                                    </select>
                                                </div>
                                                <div class="col-md-1">
                                                    <button type="button" @click="getTecnicasHC()" class="btn btn-success"><i class="cil-plus"></i></button>
                                                </div>
                                            </div>
                                        </template>
                                        <template v-if="arrayTecnicasHC_Linea.length > 0">
                                            <table class="table table-responsive-sm table-striped table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>Etapa</th>
                                                        <th>Rutina</th>
                                                        <th>Tipo de Archivo</th>
                                                        <th>Opciones</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(TecnicasHC_Linea,index) in arrayTecnicasHC_Linea" :key="TecnicasHC_Linea.id">
                                                        <td v-text="TecnicasHC_Linea.descripcion_historia_clinica_tecnica_etapa"></td> 
                                                        <td v-text="TecnicasHC_Linea.descripcion_historia_clinica_tecnica"></td> 
                                                        <td>
                                                            <template v-if="TecnicasHC_Linea.tipo_archivo==1">
                                                                <span class="cib-youtube"></span> Video
                                                            </template>
                                                            <template v-if="TecnicasHC_Linea.tipo_archivo==2">
                                                                <span class="cib-adobe-acrobat-reader"></span> PDF
                                                            </template>
                                                            <template v-if="TecnicasHC_Linea.tipo_archivo==3">
                                                                <span class="cib-zapier"></span> OTROS
                                                            </template>
                                                        </td> 
                                                        <td>
                                                            <button type="button" @click="abrirModal('rutinas_hc', TecnicasHC_Linea, index)" class="btn btn-success btn-sm" title="Detalle">
                                                                <template v-if="tipoAccion_hc==1">
                                                                    <i class="cil-pencil"></i>
                                                                </template>
                                                                <template v-if="tipoAccion_hc==2">
                                                                    <i class="cil-info"></i>
                                                                </template>
                                                            </button>
                                                            <button @click="dropTecnicasHC(index)" type="button" class="btn btn-danger btn-sm" v-if="tipoAccion_hc==1">
                                                                <i class="cil-trash"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <hr>
                                            <div class="form-group row">
                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                <button type="button" @click="impresionHC('PreVisualizacionRutina', 0)" class="btn btn-info" v-if="tipoAccion_hc==1">
                                                    <i class="cib-adobe-acrobat-reader"></i>&nbsp;Pre Visualizar Rutina
                                                </button>
                                                <button type="button" @click="impresionHC('VisualizacionRutina', id_hc)" class="btn btn-info" v-if="tipoAccion_hc==2">
                                                    <i class="cib-adobe-acrobat-reader"></i>&nbsp;Visualizar Rutina
                                                </button>
                                            </div>
                                        </template>
                                    </div>

                                    <!-- CONCEPTOS CUANDO ES QUIROPRAXIA (SINO VA ABAJO OCUPANDO TODA LA PANTALLA) -->
                                    <div class="col-md-6">
                                        <template v-if="tipoAccion_hc==1">
                                            <div class="form-group row">
                                                <label class="col-md-2 form-control-label" >Conceptos</label>
                                                <div class="col-md-8">
                                                    <select class="form-control" v-model="id_conceptoshc" id="selectIdConceptosHC">
                                                        <option value="0" disabled>Seleccione el concepto</option>
                                                        <option v-for="conceptosHC in arrayConceptosHC" :key="conceptosHC.id" :value="conceptosHC.id" v-text="conceptosHC.descripcion"></option>
                                                    </select>
                                                </div>
                                                <div class="col-md-1">
                                                    <button type="button" @click="getConceptosHC()" class="btn btn-success"><i class="cil-plus"></i></button>
                                                </div>
                                            </div>
                                        </template>
                                        <template v-if="arrayConceptosHC_Linea.length > 0">
                                            <table class="table table-responsive-sm table-striped table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>Concepto</th>
                                                        <th>Nota</th>
                                                        <th>Opciones</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(ConceptosHC_Linea,index) in arrayConceptosHC_Linea" :key="ConceptosHC_Linea.id">
                                                        <td v-text="ConceptosHC_Linea.descripcion_historia_clinica_concepto"></td> 
                                                        <template v-if="tipoAccion_hc==1">
                                                            <td>
                                                                <input type="text" v-model="ConceptosHC_Linea.nota" class="form-control" placeholder="" v-if="ConceptosHC_Linea.tipo_historia_clinica_concepto == 2">
                                                            </td>
                                                        </template>
                                                        <template v-else>
                                                            <td v-text="ConceptosHC_Linea.nota" v-if="ConceptosHC_Linea.tipo_historia_clinica_concepto == 2"></td> 
                                                            <td v-else></td> 
                                                        </template>
                                                        <td>
                                                            <button type="button" @click="abrirModal('conceptos_hc', ConceptosHC_Linea, index)" class="btn btn-success btn-sm" title="Detalle">
                                                                <template v-if="tipoAccion_hc==1">
                                                                    <i class="cil-pencil"></i>
                                                                </template>
                                                                <template v-if="tipoAccion_hc==2">
                                                                    <i class="cil-info"></i>
                                                                </template>
                                                            </button>
                                                            <template v-if="tipoAccion_hc==1">
                                                                <button @click="dropConceptosHC(index)" type="button" class="btn btn-danger btn-sm">
                                                                    <i class="cil-trash"></i>
                                                                </button>
                                                            </template>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <hr>
                                        </template>
                                    </div>
                                </template>
                            </div>
                            
                            <!-- LEG CHECKS QUIROPRACTICOS -->
                            <template v-if="general_tipo_sistema == 1">
                                <fieldset class="border p-1">
                                    <legend  class="w-auto" style="font-size: 15px"><b>Leg Check</b></legend>
                                    <div class="form-group row">
                                        <label class="col-md-1 form-control-label">Derecha</label>
                                        <div class="col-md-1" v-if="tipoAccion_hc==1">
                                            <input type="text" v-model="leg_checks_pierna_derecha_hc" class="form-control" maxlength="6" >
                                        </div>
                                        <div class="col-md-1" v-if="tipoAccion_hc==2">
                                            <input type="text" v-model="leg_checks_pierna_derecha_hc" class="form-control"  readonly >
                                        </div>
                                        <label class="col-md-1"></label>
                                        <label class="col-md-1 form-control-label">Izquierda</label>
                                        <div class="col-md-1" v-if="tipoAccion_hc==1">
                                            <input type="text" v-model="leg_checks_pierna_izquierda_hc" class="form-control" maxlength="6" >
                                        </div>
                                        <div class="col-md-1" v-if="tipoAccion_hc==2">
                                            <input type="text" v-model="leg_checks_pierna_izquierda_hc" class="form-control"  readonly >
                                        </div>
                                    </div>
                                </fieldset>
                            </template>
                            <br>
                            <div class="form-group row">
                                <label class="col-md-1 form-control-label">Observaciones</label>
                                <div class="col-md-11" v-if="tipoAccion_hc==1">
                                    <textarea class="col-md-12" v-model="observacion_hc"  rows="15"></textarea>
                                </div>
                                <div class="col-md-11" v-if="tipoAccion_hc==2">
                                    <textarea class="col-md-12" v-model="observacion_hc"  rows="15" readonly></textarea>
                                </div>
                            </div>
                            
                            <template v-if="arrayArchivosHC_Linea.length > 0">
                                <hr>
                                <table class="table table-responsive-sm table-striped table-sm">
                                    <thead>
                                        <tr>
                                            <th>Titulo Archivo</th>
                                            <th>Tipo Archivo</th>
                                            <th>Opciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(ArchivosHC_Linea,index) in arrayArchivosHC_Linea" :key="ArchivosHC_Linea.id">
                                            <td v-text="ArchivosHC_Linea.titulo"></td> 
                                            <td>
                                                <template v-if="ArchivosHC_Linea.tipo_archivo == 1">
                                                    <span class="cib-autotask">&nbsp;&nbsp;IMAGEN</span> 
                                                </template>
                                                <template v-if="ArchivosHC_Linea.tipo_archivo == 2">
                                                    <span class="cib-adobe-acrobat-reader">&nbsp;&nbsp;PDF</span> 
                                                </template>
                                            </td> 
                                            <td>
                                                <template v-if="tipoAccion_hc==2">
                                                    <button type="button" @click="accionArchivoHC('visualiza', index)" class="btn btn-success btn-sm" title="Detalle">    
                                                        <i class="cil-info"></i>
                                                    </button>
                                                </template>
                                                <template v-if="tipoAccion_hc==1">
                                                    <button @click="accionArchivoHC('elimina', index)" type="button" class="btn btn-danger btn-sm">
                                                        <i class="cil-trash"></i>
                                                    </button>
                                                </template>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </template>
                            <div class="form-group row" v-if="archivos_historias_clinicas==1 && tipoAccion_hc==1 && arrayArchivosHC_Linea.length == 0">
                                <div class="col-md-10"></div>
                                <button type="button" @click="abrirModal('archivos_hc')" class="btn btn-success">
                                    <i class="cil-plus"></i>&nbsp;Cargar Archivo
                                </button>
                            </div>
                            <hr>

                            <div class="form-group row" v-if="tipoAccion_hc==1 && parametro_portal_pacientes==1">
                                <label class="col-md-1 form-control-label" >Visible en portal web</label>
                                <div class="col-md-1">
                                    <select class="form-control" v-model="portal_paciente_hc">
                                        <option value="1">Si</option>
                                        <option value="2">No</option>
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" v-if="tipoAccion_hc==1" class="btn btn-success" @click="insertCampos_hc()">
                            <i class="cil-check-alt"></i>&nbsp;Guardar
                        </button>
                        <button type="button" class="btn btn-danger" @click="cerrarModal('historicas_clinicas_abm_pregunta')" v-if="tipoAccion_hc==1">
                            <i class="cil-x"></i>&nbsp;Cerrar
                        </button>
                        <button type="button" class="btn btn-danger" @click="cerrarModal('historicas_clinicas_abm')" v-if="tipoAccion_hc==2">
                            <i class="cil-x"></i>&nbsp;Cerrar
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <!--MODAL DE INSERT Y UPDATE NOTAS DE HISTORIA CLINICA-->
        <div class="modal fade" tabindex="-1" :class="{'mostrar' : modal_hc==3}" role="dialog" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true" id="modalConceptosHC">
            <div class="modal-dialog" role="document" style="max-width: 90%; top: 25px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" v-text="tituloModal_hc"></h4>
                        <button type="button" class="close" @click="cerrarModal('conceptos_hc')" aria-label="Close" style="color: rgb(255, 255, 255);">
                            <span aria-hidden="true"><i class="cil-x"></i></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="" method="post" enctype="multipart/form-data" class="form-horizontal" name="formConceptosHC">
                            <div class="form-group row">
                                <label class="col-md-1 form-control-label">Descripcion</label>
                                <div class="col-md-4">
                                    <input type="text" v-model="descripcion_conceptoshc" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-1 form-control-label">Nota</label>
                                <div class="col-md-11" v-if="tipoAccion_hc==1">
                                    <textarea class="col-md-12" v-model="nota_conceptoshc"  rows="20"></textarea>
                                </div>
                                <div class="col-md-11" v-if="tipoAccion_hc==2">
                                    <textarea class="col-md-12" v-model="nota_conceptoshc"  rows="20" readonly></textarea>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" v-if="tipoAccion_hc==1" class="btn btn-success" @click="updateConceptosHCLinea">
                            <i class="cil-check-alt"></i>&nbsp;Guardar
                        </button>
                        <button type="button" class="btn btn-danger" @click="cerrarModal('conceptos_hc')">
                            <i class="cil-x"></i>&nbsp;Cerrar
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <!--MODAL MODIFICA RUTINAS -->
        <div class="modal fade" tabindex="-1" :class="{'mostrar' : modal_hc==4}" role="dialog" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true" id="modalTecnicasHC">
            <div class="modal-dialog" role="document" style="max-width: 90%; top: 25px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" v-text="tituloModal_hc"></h4>
                        <button type="button" class="close" @click="cerrarModal('rutinas_hc')" aria-label="Close" style="color: rgb(255, 255, 255);">
                            <span aria-hidden="true"><i class="cil-x"></i></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="" method="post" enctype="multipart/form-data" class="form-horizontal" name="formTecnicasHC">
                            <br>
                            <div class="form-group row">
                                <label class="col-md-1 form-control-label">Rutina</label>
                                <div class="col-md-4">
                                    <input type="text" v-model="descripcion_tecnicashc" class="form-control" readonly>
                                </div>
                            </div>
                            <fieldset class="border p-1">
                                <legend class="w-auto" style="color: blue;"><strong>Dias de la semana</strong></legend>
                                <div class="form-group row">
                                    <div class="col-md-1"></div>
                                    <label class="c-switch c-switch-label c-switch-pill c-switch-success" v-if="tipoAccion_hc==1">
                                        <input class="c-switch-input" type="checkbox" v-model="lunes_tecnicashc"><span class="c-switch-slider" data-checked="Si" data-unchecked="No"></span>
                                    </label>
                                    <label class="c-switch c-switch-label c-switch-pill c-switch-success" v-else>
                                        <input class="c-switch-input" type="checkbox" v-model="lunes_tecnicashc" disabled><span class="c-switch-slider" data-checked="Si" data-unchecked="No"></span>
                                    </label>
                                    <label class="col-md-1">Lunes</label>
                                    <div class="col-md-1"></div>
                                    <template v-if="lunes_tecnicashc">
                                        <div class="col-md-1">
                                            <input type="text" v-model="lunes_orden_tecnicashc" class="form-control" v-if="tipoAccion_hc==1">
                                            <input type="text" v-model="lunes_orden_tecnicashc" class="form-control" v-if="tipoAccion_hc==2" readonly>
                                        </div>
                                    </template>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-1"></div>
                                    <label class="c-switch c-switch-label c-switch-pill c-switch-success" v-if="tipoAccion_hc==1">
                                        <input class="c-switch-input" type="checkbox" v-model="martes_tecnicashc"><span class="c-switch-slider" data-checked="Si" data-unchecked="No"></span>
                                    </label>
                                    <label class="c-switch c-switch-label c-switch-pill c-switch-success" v-else>
                                        <input class="c-switch-input" type="checkbox" v-model="martes_tecnicashc" disabled><span class="c-switch-slider" data-checked="Si" data-unchecked="No"></span>
                                    </label>
                                    <label class="col-md-1">Martes</label>
                                    <div class="col-md-1"></div>
                                    <template v-if="martes_tecnicashc">
                                        <div class="col-md-1">
                                            <input type="text" v-model="martes_orden_tecnicashc" class="form-control" v-if="tipoAccion_hc==1">
                                            <input type="text" v-model="martes_orden_tecnicashc" class="form-control" v-if="tipoAccion_hc==2" readonly>
                                        </div>
                                    </template>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-1"></div>
                                    <label class="c-switch c-switch-label c-switch-pill c-switch-success" v-if="tipoAccion_hc==1">
                                        <input class="c-switch-input" type="checkbox" v-model="miercoles_tecnicashc"><span class="c-switch-slider" data-checked="Si" data-unchecked="No"></span>
                                    </label>
                                    <label class="c-switch c-switch-label c-switch-pill c-switch-success" v-else>
                                        <input class="c-switch-input" type="checkbox" v-model="miercoles_tecnicashc" disabled><span class="c-switch-slider" data-checked="Si" data-unchecked="No"></span>
                                    </label>
                                    <label class="col-md-1">Miercoles</label>
                                    <div class="col-md-1"></div>
                                    <template v-if="miercoles_tecnicashc">
                                        <div class="col-md-1">
                                            <input type="text" v-model="miercoles_orden_tecnicashc" class="form-control" v-if="tipoAccion_hc==1">
                                            <input type="text" v-model="miercoles_orden_tecnicashc" class="form-control" v-if="tipoAccion_hc==2" readonly>
                                        </div>
                                    </template>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-1"></div>
                                    <label class="c-switch c-switch-label c-switch-pill c-switch-success" v-if="tipoAccion_hc==1">
                                        <input class="c-switch-input" type="checkbox" v-model="jueves_tecnicashc"><span class="c-switch-slider" data-checked="Si" data-unchecked="No"></span>
                                    </label>
                                    <label class="c-switch c-switch-label c-switch-pill c-switch-success" v-else>
                                        <input class="c-switch-input" type="checkbox" v-model="jueves_tecnicashc" disabled><span class="c-switch-slider" data-checked="Si" data-unchecked="No"></span>
                                    </label>
                                    <label class="col-md-1">Jueves</label>
                                    <div class="col-md-1"></div>
                                    <template v-if="jueves_tecnicashc">
                                        <div class="col-md-1">
                                            <input type="text" v-model="jueves_orden_tecnicashc" class="form-control" v-if="tipoAccion_hc==1">
                                            <input type="text" v-model="jueves_orden_tecnicashc" class="form-control" v-if="tipoAccion_hc==2" readonly>
                                        </div>
                                    </template>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-1"></div>
                                    <label class="c-switch c-switch-label c-switch-pill c-switch-success" v-if="tipoAccion_hc==1">
                                        <input class="c-switch-input" type="checkbox" v-model="viernes_tecnicashc"><span class="c-switch-slider" data-checked="Si" data-unchecked="No"></span>
                                    </label>
                                    <label class="c-switch c-switch-label c-switch-pill c-switch-success" v-else>
                                        <input class="c-switch-input" type="checkbox" v-model="viernes_tecnicashc" disabled><span class="c-switch-slider" data-checked="Si" data-unchecked="No"></span>
                                    </label>
                                    <label class="col-md-1">Viernes</label>
                                    <div class="col-md-1"></div>
                                    <template v-if="viernes_tecnicashc">
                                        <div class="col-md-1">
                                            <input type="text" v-model="viernes_orden_tecnicashc" class="form-control" v-if="tipoAccion_hc==1">
                                            <input type="text" v-model="viernes_orden_tecnicashc" class="form-control" v-if="tipoAccion_hc==2" readonly>
                                        </div>
                                    </template>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-1"></div>
                                    <label class="c-switch c-switch-label c-switch-pill c-switch-success" v-if="tipoAccion_hc==1">
                                        <input class="c-switch-input" type="checkbox" v-model="sabado_tecnicashc"><span class="c-switch-slider" data-checked="Si" data-unchecked="No"></span>
                                    </label>
                                    <label class="c-switch c-switch-label c-switch-pill c-switch-success" v-else>
                                        <input class="c-switch-input" type="checkbox" v-model="sabado_tecnicashc" disabled><span class="c-switch-slider" data-checked="Si" data-unchecked="No"></span>
                                    </label>
                                    <label class="col-md-1">Sabado</label>
                                    <div class="col-md-1"></div>
                                    <template v-if="sabado_tecnicashc">
                                        <div class="col-md-1">
                                            <input type="text" v-model="sabado_orden_tecnicashc" class="form-control" v-if="tipoAccion_hc==1">
                                            <input type="text" v-model="sabado_orden_tecnicashc" class="form-control" v-if="tipoAccion_hc==2" readonly>
                                        </div>
                                    </template>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-1"></div>
                                    <label class="c-switch c-switch-label c-switch-pill c-switch-success" v-if="tipoAccion_hc==1">
                                        <input class="c-switch-input" type="checkbox" v-model="domingo_tecnicashc"><span class="c-switch-slider" data-checked="Si" data-unchecked="No"></span>
                                    </label>
                                    <label class="c-switch c-switch-label c-switch-pill c-switch-success" v-else>
                                        <input class="c-switch-input" type="checkbox" v-model="domingo_tecnicashc" disabled><span class="c-switch-slider" data-checked="Si" data-unchecked="No"></span>
                                    </label>
                                    <label class="col-md-1">Domingo</label>
                                    <div class="col-md-1"></div>
                                    <template v-if="domingo_tecnicashc">
                                        <div class="col-md-1">
                                            <input type="text" v-model="domingo_orden_tecnicashc" class="form-control" v-if="tipoAccion_hc==1">
                                            <input type="text" v-model="domingo_orden_tecnicashc" class="form-control" v-if="tipoAccion_hc==2" readonly>
                                        </div>
                                    </template>
                                </div>
                            </fieldset>
                            <br>
                            <div class="form-group row">
                                <label class="col-md-1 form-control-label">Nota</label>
                                <div class="col-md-11" v-if="tipoAccion_hc==1">
                                    <textarea class="col-md-12" v-model="nota_tecnicashc"  rows="20"></textarea>
                                </div>
                                <div class="col-md-11" v-if="tipoAccion_hc==2">
                                    <textarea class="col-md-12" v-model="nota_tecnicashc"  rows="20" readonly></textarea>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" v-if="tipoAccion_hc==1" class="btn btn-success" @click="updateTecnicasHC">
                            <i class="cil-check-alt"></i>&nbsp;Guardar
                        </button>
                        <button type="button" class="btn btn-danger" @click="cerrarModal('rutinas_hc')">
                            <i class="cil-x"></i>&nbsp;Cerrar
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <!--MODAL NUEVO ARCHIVOS -->
        <div class="modal fade" tabindex="-1" :class="{'mostrar' : modal_hc==5}" role="dialog" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true" id="modalArchivosHC">
            <div class="modal-dialog" role="document" style="max-width: 90%; top: 25px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" v-text="tituloModal_hc"></h4>
                        <button type="button" class="close" @click="cerrarModal('archivos_hc')" aria-label="Close" style="color: rgb(255, 255, 255);">
                            <span aria-hidden="true"><i class="cil-x"></i></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="" method="post" enctype="multipart/form-data" class="form-horizontal" name="formArchivosHC">
                            <div class="form-group row">
                                <label class="col-md-2 col-form-label">Tipo de archivo</label>
                                <div class="col-md-5">
                                    <div class="radio" id="tipo_archivoshc">
                                        <label>
                                            <input type="radio" v-model="tipo_archivoshc" value="1">
                                        </label>
                                        <label><span class="cib-autotask"></span></label>&nbsp;&nbsp;
                                        <label>Imagenes</label>
                                        <label></label>
                                        <label></label>
                                        <label></label>
                                        <label></label>
                                        <label></label>
                                        <label></label>
                                        <label> - </label>
                                        <label></label>
                                        <label></label>
                                        <label></label>
                                        <label></label>
                                        <label></label>
                                        <label></label>
                                        <label>
                                            <input type="radio" v-model="tipo_archivoshc" value="2">
                                        </label>
                                        <label><span class="cib-adobe-acrobat-reader"></span></label>&nbsp;&nbsp;
                                        <label>PDF</label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-2 form-control-label">Titulo</label>
                                <div class="col-md-9">
                                    <input type="text" v-model="titulo_archivoshc" class="form-control" maxlength="200">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-2 form-control-label">Archivo</label>
                                <input type="file" @change="selectArchivosHC" aria-label="Archivo" accept=".jpg, .jpeg, .png" v-if="tipo_archivoshc ==1">
                                <input type="file" @change="selectArchivosHC" aria-label="Archivo" accept=".pdf" v-if="tipo_archivoshc ==2">
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" v-if="tipoAccion_hc==1" class="btn btn-success" @click="accionArchivoHC('nuevo')">
                            <i class="cil-check-alt"></i>&nbsp;Guardar
                        </button>
                        <button type="button" class="btn btn-danger" @click="cerrarModal('archivos_hc')">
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
    import vSelect from 'vue-select';
    import 'vue-select/dist/vue-select.css';
    import Moment from "moment";

    import DatePicker from 'vue2-datepicker';
    import 'vue2-datepicker/index.css';
    import 'vue2-datepicker/locale/es';

    export default {
        props : ['ruta', 'general_tipo_sistema'],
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

                // Campos exclusivas del COMPONENTE
                id : 0,
                ficha : 0,
                apellido : '',
                nombre : '',
                dni : 0,
                id_localidad : 0,
                localidad : '',
                domicilio : '',
                fecha_nacimiento : '',
                genero : 0,
                fecha_alta : '',
                e_mail : '',
                telefono : '',
                celular : '',
                id_obra_social_1 : 0,
                nro_afiliado_1 : '',
                nro_plan_1 : '',
                id_obra_social_2 : 0,
                nro_afiliado_2 : '',
                nro_plan_2 : '',
                id_condicion_iva_empresa : 0,
                cuit : '',
                id_paciente_recomendacion : 0,
                id_paciente_profesion : 0,
                paciente_suma : 0,
                id_paciente_suma : 0,
                paciente_suma_nombre : '',
                activo : 0,
                activo_web : 0,
                leyenda_obra_social_1 : '',
                leyenda_obra_social_2 : '',
                id_pais : 0,
                id_medico_cabecera : 0,
                id_pais_codigo_area : 0,
                whatsapp_titular : 0,
                observacion : '',

                // Campos excluisivos de la ficha quiropraxica
                modalFichaQuiropraxia : 0,
                tituloModalFichaQuiropraxia : '',
                quiropraxia_id : 0,
                quiropraxia_nacimiento : 0,
                quiropraxia_nacimiento_descripcion : '',
                quiropraxia_accidentes : 0,
                quiropraxia_accidentes_descripcion : '',
                quiropraxia_estres : 0,
                quiropraxia_estres_descripcion : '',
                quiropraxia_dormir : 0,
                quiropraxia_dormir_descripcion : '',
                quiropraxia_cirugia : 0,
                quiropraxia_cirugia_descripcion : '',
                quiropraxia_quiropraxia : 0,
                quiropraxia_quiropraxia_descripcion : '',
                quiropraxia_dolor_hombros : 0,
                quiropraxia_restriccion_movimientos : 0,
                quiropraxia_dolor_cabeza : 0,
                quiropraxia_dolor_cuello : 0,
                quiropraxia_nauseas : 0,
                quiropraxia_ciatica : 0,
                quiropraxia_mal_humor : 0,
                quiropraxia_cancer : 0,
                quiropraxia_dolor_brazo : 0,
                quiropraxia_nerviosismo : 0,
                quiropraxia_dolor_pecho : 0,
                quiropraxia_enfermedad_cardiaca : 0,
                quiropraxia_debilidad_muscular : 0,
                quiropraxia_convulsiones : 0,
                quiropraxia_descanso_inadecuado : 0,
                quiropraxia_cansancio : 0,
                quiropraxia_accidente_cerebrovascular : 0,
                quiropraxia_difucultad_audicion : 0,
                quiropraxia_molestias_mestruales : 0,
                quiropraxia_dolor_lumbar : 0,
                quiropraxia_problemas_caminar : 0,
                quiropraxia_hormigueo_extremidades : 0,
                quiropraxia_mareo_vertigo : 0,
                quiropraxia_contractura_muscular : 0,
                quiropraxia_observacion : '',

                // Variables exclusivas del COMPONENTE
                arrayObraSocial1 : [],
                arrayObraSocial2 : [],
                arrayLocalidades : [],
                arrayCondicionIVA : [],
                arrayProfesiones : [],
                arrayRecomendaciones : [],
                arrayPacientesSuma : [],
                arrayPacientesACargo : [],
                arrayPaises : [],
                arrayMedicos : [],
                arrayPaisesCodigoArea : [],

                id_obra_social_particular : 0,
                id_condicion_iva_cf : 0,
                parametro_portal_pacientes : 0,
                parametro_id_pais : 0,
                parametro_id_pais_argentina : 10,
                parametro_whatsapp : 0,
                user_id_rol : 0,
                archivos_historias_clinicas : 0,

                // Variables de Historias clinicas
                arrayCampos_hc : [],
                modal_hc : 0,
                tituloModal_hc : '',
                tipoAccion_hc : 0,
                visualizacion_hc : 0,
                ultimo_turno_hc : '', 
                observacion_paciente_hc : '',
                texto_hc : '',

                //Paginacion HC
                pagination_hc : {
                    'total' : 0,
                    'current_page' : 0,
                    'per_page' : 0,
                    'last_page' : 0,
                    'first_item' : 0,
                    'last_item' : 0,
                },
                offset_hc : 3,

                id_hc : 0,
                id_paciente_hc : 0,
                paciente_hc : '',
                id_turnos_lineas_hc : 0,
                turnos_lineas_hc : '',
                fecha_hc : '',
                descripcion_hc : '',
                observacion_hc : '',
                leg_checks_pierna_derecha_hc : 0,
                leg_checks_pierna_izquierda_hc : 0,
                portal_paciente_hc : 0,

                // Variables de Conceptos HC
                id_conceptoshc : 0,
                descripcion_conceptoshc : '',
                nota_conceptoshc : '',
                index_conceptoshc : 0,
                id_tecnicashc : 0,
                id_historia_clinica_tecnica_etapa_tecnicashc : 0,
                arrayConceptosHC : [],
                arrayTecnicasHC : [],
                arrayHCTecnicasEtapas : [],
                arrayConceptosHC_Linea : [],
                arrayTecnicasHC_Linea : [],
                arrayArchivosHC_Linea : [],

                // Variables de Tecnicas/Rutinas
                descripcion_tecnicashc : '',
                index_tecnicashc : 0,
                lunes_tecnicashc : false,
                martes_tecnicashc : false,
                miercoles_tecnicashc : false,
                jueves_tecnicashc : false,
                viernes_tecnicashc : false,
                sabado_tecnicashc : false,
                domingo_tecnicashc : false,
                nota_tecnicashc : '',
                lunes_orden_tecnicashc : 0,
                martes_orden_tecnicashc : 0,
                miercoles_orden_tecnicashc : 0,
                jueves_orden_tecnicashc : 0,
                viernes_orden_tecnicashc : 0,
                sabado_orden_tecnicashc : 0,
                domingo_orden_tecnicashc : 0,

                // Variables de Archivos
                nuevo_archivoshc : false,
                archivoshc : null,
                tipo_archivoshc : 0,
                titulo_archivoshc : '', 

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
            },
            isActived_hc: function(){
                return this.pagination_hc.current_page;
            },
            pagesNumber_hc: function(){
                if(!this.pagination_hc.last_item){
                    return[];
                }

                // Primera Pagina
                var first_page_hc = this.pagination_hc.current_page - this.offset_hc;
                if(first_page_hc < 1) {
                    first_page_hc = 1;
                }

                // Ultima Pagina
                var last_page_hc = first_page_hc + (this.offset_hc * 2);
                if(last_page_hc >= this.pagination_hc.last_page) {
                    last_page_hc = this.pagination_hc.last_page;
                }

                var pagesArray_hc = [];
                while(first_page_hc <= last_page_hc){
                    pagesArray_hc.push(first_page_hc);
                    first_page_hc++;
                }
                return pagesArray_hc;
            }
        },
        methods : {
            subStr(parText){
                return parText.substring(0, 100)
            },  
            listarCampos (page, busqueda){
                let me = this;
                var url = this.ruta + '/pacientes?page='+page+'&busqueda='+busqueda;

                axios.get(url).then(function (response) {
                    me.arrayCampos = response.data.table.data;
                    me.pagination = response.data.pagination;
                }).catch(function (error) {
                    console.log(error);
                });
            },
            cambiarPagina(page, busqueda){
                let me = this;

                // Actualiza la pagina actual
                me.pagination.current_page = page;

                me.listarCampos(page, busqueda);
            },
            listarCampos_hc (page, id_paciente){
                let me = this;
                //this.arrayCampos_hc = [];
                this.ultimo_turno_hc = '';
                this.observacion_paciente_hc = '';
                this.texto_hc = '';

                // GRILLA
                var url = this.ruta + '/historias_clinicas?page='+page+'&id_paciente='+id_paciente;
                axios.get(url).then(function (response) {
                    me.arrayCampos_hc = response.data.table.data;
                    me.pagination_hc = response.data.pagination;
                    me.observacion_paciente_hc = response.data.table.data[0]['observacion_paciente'];
                })
                    .catch(function (error) {
                    console.log(error);
                });

                // TEXTO
                var url = this.ruta + "/historias_clinicas/index_general?id_paciente="+id_paciente+"&desde_fecha=01/01/1900&hasta_fecha=31/12/9999";
                axios.get(url).then(function (response) {
                    me.texto_hc = '' + '\n';
                    me.texto_hc = me.texto_hc + 'EDAD: ' + response.data.historias[0]['fecha_nacimiento'] + '\n';
                    me.texto_hc = me.texto_hc + '--------------------------------------------------------------------------------------------' + '\n';
                    me.texto_hc = me.texto_hc + response.data.historias[0]['obra_social'] + '\n';
                    me.texto_hc = me.texto_hc + '\n';
                    me.texto_hc = me.texto_hc + '*************************' + '\n';
                    me.texto_hc = me.texto_hc + '** HISTORIA CLINICA **' + '\n';
                    me.texto_hc = me.texto_hc + '*************************' + '\n' + '\n';
                    me.texto_hc = me.texto_hc + response.data.historias[0]['historia'];
                }).catch(function (error) {
                    console.log(error);
                });

                // ULTIMO TURNO
                var url = this.ruta + '/turnos/get_ultimo_turno_paciente?id_paciente='+id_paciente+'&fecha=31/12/9999';
                axios.get(url).then(function (response) {
                    if (response.data.turno.length > 0) {
                        me.ultimo_turno_hc = 'ULTIMO TUNO: ' + Moment(response.data.turno[0].fecha).format('DD/MM/YYYY') + ' - ' + response.data.turno[0].medico_especialidad + ' - ' + response.data.turno[0].hora;
                    } else {
                        me.ultimo_turno_hc = 'SIN TURNOS PREVIOS';
                    }
                    
                }).catch(function (error) {
                    console.log(error);
                });
            },
            cambiarPagina_hc(page, id_paciente){
                let me = this;

                // Actualiza la pagina actual
                me.pagination_hc.current_page = page;

                me.listarCampos_hc(page, id_paciente);
            },
            insertCampos(){
                this.error = 0;
                this.errors = [];

                if ( this.id_condicion_iva_empresa==this.id_condicion_iva_cf) {
                    this.cuit = this.dni;
                }

                if (this.paciente_suma == 2) {
                    var wid_paciente_suma = 0;
                } else {
                    var wid_paciente_suma = this.id_paciente_suma;
                }

                let me = this;
                axios.post(this.ruta + '/pacientes/store',{
                    'id': 0,
                    'ficha' : this.ficha,
                    'apellido': this.apellido,
                    'nombre': this.nombre,
                    'dni': this.dni,
                    'id_localidad': this.id_localidad,
                    'domicilio': this.domicilio,
                    'fecha_nacimiento': this.fecha_nacimiento,
                    'genero': this.genero,
                    'fecha_alta': this.fecha_alta,
                    'e_mail': this.e_mail,
                    'telefono': this.telefono,
                    'celular': this.celular,
                    'id_obra_social_1': this.id_obra_social_1,
                    'nro_afiliado_1': this.nro_afiliado_1,
                    'nro_plan_1': this.nro_plan_1,
                    'id_obra_social_2': this.id_obra_social_2,
                    'nro_afiliado_2': this.nro_afiliado_2,
                    'nro_plan_2': this.nro_plan_2,
                    'id_condicion_iva_empresa' : this.id_condicion_iva_empresa,
                    'cuit' : this.cuit,
                    'id_paciente_recomendacion' : this.id_paciente_recomendacion,
                    'id_paciente_profesion' : this.id_paciente_profesion, 
                    'id_paciente_suma' : wid_paciente_suma,
                    'activo': 1,
                    'activo_web': 1,
                    'id_pais' : this.id_pais,
                    'id_medico_cabecera' : this.id_medico_cabecera,
                    'id_pais_codigo_area' : this.id_pais_codigo_area,
                    'whatsapp_titular' : this.whatsapp_titular,
                    'observacion' : this.observacion
                }).then(function (response){
                    if (me.general_tipo_sistema == 1) {
                        swal.fire({
                            title: 'Desea Cargar la ficha de quiropraxia?',
                            //text: "You won't be able to revert this!",
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonText: 'Si, Aceptar!',
                            cancelButtonText: 'No, cancelar!',
                            customClass: {
                                confirmButton: 'btn btn-success',
                                cancelButton: 'btn btn-danger'
                            },
                            buttonsStyling: false,
                            reverseButtons: true,
                            target: document.getElementById('modalInsertUpdate')
                        }).then((result) => {
                            if (result.isConfirmed) {
                                var wdni = me.dni;

                                me.cerrarModal('pacientes');
                                me.listarCampos(1, me.busqueda);

                                // Obtiene los datos del paciente
                                axios.get(me.ruta + '/pacientes/get_dni?dni='+wdni).then(function (response) {
                                    me.abrirModal('update_ficha_quiropraxia', response.data.paciente[0]);
                                    //console.log(response);
                                }).catch(function (error) {
                                    console.log(error);
                                    //alert(error);
                                });

                                me.abrirModal('update_ficha_quiropraxia');
                            } else if (result.dismiss === swal.DismissReason.cancel) {
                                // Mensaje para mostrar un mesnaje
                                me.cerrarModal('pacientes');
                                me.listarCampos(1, me.busqueda);
                            }
                        })
                    } else {
                        me.cerrarModal('pacientes');
                        me.listarCampos(1, me.busqueda);
                    }

                }).catch(function (error) {
                    me.error = 1;
                    me.errors = error.response.data.errors;
                    //console.log(error);
                });
            },
            updateCampos(){
                this.error = 0;
                this.errors = [];

                if ( this.id_condicion_iva_empresa==this.id_condicion_iva_cf) {
                    this.cuit = this.dni;
                }

                let me = this;

                if (this.paciente_suma == 2) {
                    var wid_paciente_suma = 0;
                } else {
                    var wid_paciente_suma = this.id_paciente_suma;
                }

                axios.put(this.ruta + '/pacientes/update',{
                    'id' : this.id,
                    'ficha' : this.ficha,
                    'apellido': this.apellido,
                    'nombre': this.nombre,
                    'dni': this.dni,
                    'id_localidad': this.id_localidad,
                    'domicilio': this.domicilio,
                    'fecha_nacimiento': this.fecha_nacimiento,
                    'genero': this.genero,
                    'fecha_alta': this.fecha_alta,
                    'e_mail': this.e_mail,
                    'telefono': this.telefono,
                    'celular': this.celular,
                    'id_obra_social_1': this.id_obra_social_1,
                    'nro_afiliado_1': this.nro_afiliado_1,
                    'nro_plan_1': this.nro_plan_1,
                    'id_obra_social_2': this.id_obra_social_2,
                    'nro_afiliado_2': this.nro_afiliado_2,
                    'nro_plan_2': this.nro_plan_2,
                    'id_condicion_iva_empresa' : this.id_condicion_iva_empresa,
                    'cuit' : this.cuit,
                    'id_paciente_recomendacion' : this.id_paciente_recomendacion,
                    'id_paciente_profesion' : this.id_paciente_profesion, 
                    'id_paciente_suma' : wid_paciente_suma,
                    'activo': this.activo,
                    'activo_web': this.activo_web,
                    'id_pais' : this.id_pais,
                    'id_medico_cabecera' : this.id_medico_cabecera,
                    'id_pais_codigo_area' : this.id_pais_codigo_area,
                    'whatsapp_titular' : this.whatsapp_titular,
                    'observacion' : this.observacion
                }).then(function (response){
                    me.cerrarModal('pacientes');
                    me.listarCampos(1, me.busqueda);

                }).catch(function (error) {
                    me.error = 1;
                    me.errors = error.response.data.errors;
                });
            },
            deleteCampos(id, nombre, apellido, dni){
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

                        axios.put(this.ruta + '/pacientes/destroy/',{
                            'id' : id,
                            'nombre' : nombre,
                            'apellido' : apellido,
                            'dni' : dni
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
            insertCampos_hc(){
                let me = this;

                this.error = 0;
                this.errors = [];

                // Agrega leyenda a las observaciones siempre y cuando se cumpla las condiciones
                if (this.observacion_hc.length==0 && (this.arrayConceptosHC_Linea.length>0 || this.leg_checks_pierna_derecha_hc != 0 || this.leg_checks_pierna_izquierda_hc != 0 || this.arrayTecnicasHC_Linea.length>0 || this.arrayArchivosHC_Linea.length>0)) {
                    this.observacion_hc = 'S/H';
                }

                if (this.arrayArchivosHC_Linea.length != 0) {
                    var wCamposHC = new FormData();
                    wCamposHC.append('id', 0);
                    wCamposHC.append('id_paciente', this.id_paciente_hc);
                    wCamposHC.append('paciente', this.paciente_hc);
                    wCamposHC.append('id_turnos_lineas', 0);
                    wCamposHC.append('fecha', this.fecha_hc);
                    wCamposHC.append('descripcion', this.descripcion_hc);
                    wCamposHC.append('observacion', this.observacion_hc);
                    wCamposHC.append('leg_checks_pierna_derecha', this.leg_checks_pierna_derecha_hc);
                    wCamposHC.append('leg_checks_pierna_izquierda', this.leg_checks_pierna_izquierda_hc);
                    wCamposHC.append('portal_paciente', this.portal_paciente_hc);
                    wCamposHC.append('conceptos_lineas' , JSON.stringify(this.arrayConceptosHC_Linea)); 
                    wCamposHC.append('tecnicas_lineas' , JSON.stringify(this.arrayTecnicasHC_Linea));
                    wCamposHC.append('archivos' , true);
                    wCamposHC.append('archivos_titulo' , this.arrayArchivosHC_Linea[0].titulo);
                    wCamposHC.append('archivos_tipo_archivo' , this.arrayArchivosHC_Linea[0].tipo_archivo);
                    wCamposHC.append('archivos_archivo' , this.arrayArchivosHC_Linea[0].archivo);

                    axios.post(this.ruta + '/historias_clinicas/store', wCamposHC).then(function (response){
                        me.cerrarModal('historicas_clinicas_abm');
                        me.listarCampos_hc(1, me.id_paciente_hc);

                        swal.fire({
                            title: "HC guardada correctamente!!!",
                            //text: "No se guardo la información ingresada en la HC",
                            icon: "success",
                            target: document.getElementById("modalHistoriaClinica"),
                        });

                    }).catch(function (error) {
                        me.error = 1;
                        me.errors = error.response.data.errors;
                        //console.log(error);
                    });

                } else {                
                    axios.post(this.ruta + '/historias_clinicas/store',{
                        'id': 0,
                        'id_paciente' : this.id_paciente_hc,
                        'paciente' : this.paciente_hc,
                        'id_turnos_lineas' : 0,
                        'fecha': this.fecha_hc,
                        'descripcion': this.descripcion_hc,
                        'observacion': this.observacion_hc,
                        'leg_checks_pierna_derecha': this.leg_checks_pierna_derecha_hc,
                        'leg_checks_pierna_izquierda': this.leg_checks_pierna_izquierda_hc,
                        'portal_paciente': this.portal_paciente_hc,
                        'conceptos_lineas' : this.arrayConceptosHC_Linea, 
                        'tecnicas_lineas' : this.arrayTecnicasHC_Linea,
                        'archivos' : false
                    }).then(function (response){
                        me.cerrarModal('historicas_clinicas_abm');
                        me.listarCampos_hc(1, me.id_paciente_hc);

                        swal.fire({
                            title: "HC guardada correctamente!!!",
                            //text: "No se guardo la información ingresada en la HC",
                            icon: "success",
                            target: document.getElementById("modalHistoriaClinica"),
                        });

                    }).catch(function (error) {
                        me.error = 1;
                        me.errors = error.response.data.errors;
                        //console.log(error);
                    });
                }
            },
            abrirModal(accion, data = [], index){
                let me = this;
                switch(accion){
                    case 'insert_paciente': {
                        // Variables
                        this.modal = 1;
                        this.tituloModal = 'Nuevo Paciente';
                        this.tipoAccion = 1;

                        // Campos
                        this.reiniciaVaribles();

                        // Inserta Valores exceptionales
                        this.fecha_nacimiento = Moment().format('DD/MM/YYYY');
                        this.fecha_alta = Moment().format('DD/MM/YYYY');
                        this.genero = 1;
                        this.celular = 'S/N';
                        this.id_obra_social_1 = this.id_obra_social_particular;
                        this.id_obra_social_2 = this.id_obra_social_particular;
                        this.id_condicion_iva_empresa = this.id_condicion_iva_cf;
                        this.paciente_suma = 2;
                        this.id_pais =  this.parametro_id_pais;
                        this.id_pais_codigo_area = this.parametro_id_pais;
                        this.whatsapp_titular = 1;

                        // Obtiene la ultima ficha
                        var url = this.ruta + '/pacientes/ficha';
                        axios.get(url).then(function (response) {
                            me.ficha = response.data.ficha + 1;
                            //console.log(response);
                        }).catch(function (error) {
                            console.log(error);
                            //alert(error);
                        });
                        
                        break;
                    }
                    case 'update_paciente': {
                        // Variables
                        this.modal = 1;
                        this.tituloModal = 'Actualiza Paciente';
                        this.tipoAccion = 2;

                        // Campos
                        this.id = data['id'];
                        this.ficha = data['ficha'];
                        this.apellido = data['apellido'];
                        this.nombre = data['nombre'];
                        this.dni = data['dni'];
                        this.id_localidad = data['id_localidad'];
                        this.domicilio = data['domicilio'];
                        this.fecha_nacimiento = Moment(data['fecha_nacimiento']).format('DD/MM/YYYY');
                        this.genero = data['genero'];
                        this.fecha_alta = Moment(data['fecha_alta']).format('DD/MM/YYYY');
                        this.e_mail = data['e_mail'];
                        this.telefono = data['telefono'];
                        this.celular = data['celular'];
                        this.id_obra_social_1 = data['id_obra_social_1'];
                        this.nro_afiliado_1 = data['nro_afiliado_1'];
                        this.nro_plan_1 = data['nro_plan_1'];
                        this.id_obra_social_2 = data['id_obra_social_2'];
                        this.nro_afiliado_2 = data['nro_afiliado_2'];
                        this.nro_plan_2 = data['nro_plan_2'];
                        this.id_condicion_iva_empresa = data['id_condicion_iva_empresa'];
                        this.cuit = data['cuit'];
                        this.id_paciente_recomendacion = data['id_paciente_recomendacion'];
                        this.id_paciente_profesion = data['id_paciente_profesion'];
                        this.id_paciente_suma = data['id_paciente_suma'];

                        if (this.id_paciente_suma != 0) {
                            this.paciente_suma = 1;

                            // Paciente Suma
                            var url = this.ruta + '/pacientes/get_paciente_suma?id_paciente='+this.id_paciente_suma;
                            axios.get(url).then(function (response) {
                                me.arrayPacientesSuma = response.data.paciente;
                                me.paciente_suma_nombre = response.data.paciente[0].paciente;

                                //console.log(response);
                            }).catch(function (error) {
                                console.log(error);
                                //alert(error);
                            });
                        } else  {
                            this.paciente_suma = 2;
                            this.paciente_suma_nombre = '';

                            // Pacientes a Cargo
                            var url = this.ruta + '/pacientes/get_pacientes_a_cargo?id_paciente='+this.id;
                            axios.get(url).then(function (response) {
                                me.arrayPacientesACargo = response.data.paciente;
                                //console.log(response);
                            }).catch(function (error) {
                                console.log(error);
                                //alert(error);
                            });
                        }

                        this.activo = data['activo'];
                        this.activo_web = data['activo_web'];
                        this.id_pais = data['id_pais'];
                        this.id_medico_cabecera = data['id_medico_cabecera'];
                        this.id_pais_codigo_area = data['id_pais_codigo_area'];
                        this.whatsapp_titular = data['whatsapp_titular'];
                        this.observacion = data['observacion'];

                        // Determina si tiene que mostrar el alerta de obra social inactiva
                        if (data['obra_social_activo_1'] == 2){
                            this.leyenda_obra_social_1 = 'La obra social ' + data['obra_social_descripcion'] + ' no esta activa.';
                        }

                        if (data['obra_social_activo_2'] == 2){
                            this.leyenda_obra_social_2 = 'La obra social ' + data['obra_social_descripcion_2'] + ' no esta activa.';
                        }

                        // Localidad
                        var url = this.ruta + '/localidades/get?id_localidad='+this.id_localidad;
                        axios.get(url).then(function (response) {
                            me.arrayLocalidades = response.data.localidad;
                            me.localidad = response.data.localidad[0].descripcion;

                            //console.log(response);
                        }).catch(function (error) {
                            console.log(error); 
                            //alert(error);
                        });

                        break;
                    }
                    case 'update_ficha_quiropraxia': {
                        this.modalFichaQuiropraxia = 1;
                        this.tituloModalFichaQuiropraxia = 'FICHA QUIROPRACTICA - '+data['apellido']+', '+data['nombre']+' ('+data['dni']+')';

                        this.GetFicha_Quiropraxia(data['id']);

                        break;
                    }   
                    case 'historias_clinicas': {
                        this.modal_hc = 1;
                        this.tituloModal_hc = 'HISTORIA CLINICA ' + data['apellido'] +' '+ data['nombre'] + ' ('+ data['dni'] + ')';

                        this.id_paciente_hc = data['id'];
                        this.paciente_hc = data['apellido'] +' '+ data['nombre'] + ' ('+ data['dni'] + ')',
                        this.visualizacion_hc = 1;
                        this.listarCampos_hc(1, this.id_paciente_hc);

                        break;
                    }
                    case 'historias_clinicas_insert': {
                        this.modal_hc = 2;
                        this.tipoAccion_hc = 1;

                        this.id_hc = 0;
                        this.id_turnos_lineas_hc = 0;
                        this.turnos_lineas_hc = '';
                        this.fecha_hc = Moment().format('DD/MM/YYYY');
                        this.descripcion_hc = '';
                        this.observacion_hc = '';
                        this.leg_checks_pierna_derecha_hc = 0;
                        this.leg_checks_pierna_izquierda_hc = 0;
                        this.portal_paciente_hc = 1;

                        break;
                    }
                    case 'historias_clinicas_visualiza': {
                        this.modal_hc = 2;
                        this.tipoAccion_hc = 2;

                        this.id_hc = data['id'];
                        this.id_turnos_lineas_hc = data['id_turnos_lineas'];
                        this.turnos_lineas_hc = data['turno_descripcion'];
                        this.fecha_hc = data['fecha'];
                        this.descripcion_hc = data['descripcion'];
                        this.observacion_hc = data['observacion'];
                        this.leg_checks_pierna_derecha_hc = data['leg_checks_pierna_derecha'];
                        this.leg_checks_pierna_izquierda_hc = data['leg_checks_pierna_izquierda'];
                        this.portal_paciente_hc = data['portal_paciente'];

                        this.getLineas_hc(this.id_hc);

                        break;
                    }
                    case 'conceptos_hc' :{
                        this.modal_hc = 3;
                        this.descripcion_conceptoshc = data['descripcion_historia_clinica_concepto'];
                        this.nota_conceptoshc = data['nota'];
                        this.index_conceptoshc = index;

                        break;
                    }

                    case 'rutinas_hc' :{
                        this.modal_hc = 4;
                        this.index_tecnicashc = index;
                        this.descripcion_tecnicashc = data['descripcion_historia_clinica_tecnica'];
                        this.lunes_tecnicashc = data['lunes'];
                        this.martes_tecnicashc = data['martes'];
                        this.miercoles_tecnicashc = data['miercoles'];
                        this.jueves_tecnicashc = data['jueves'];
                        this.viernes_tecnicashc = data['viernes'];
                        this.sabado_tecnicashc = data['sabado'];
                        this.domingo_tecnicashc = data['domingo'];
                        this.nota_tecnicashc = data['nota'];
                        this.lunes_orden_tecnicashc = data['lunes_orden'];
                        this.martes_orden_tecnicashc = data['martes_orden'];
                        this.miercoles_orden_tecnicashc = data['miercoles_orden'];
                        this.jueves_orden_tecnicashc = data['jueves_orden'];
                        this.viernes_orden_tecnicashc = data['viernes_orden'];
                        this.sabado_orden_tecnicashc = data['sabado_orden'];
                        this.domingo_orden_tecnicashc = data['domingo_orden'];

                        break;
                    }

                    case 'archivos_hc' :{
                        this.modal_hc = 5;
                        this.tipo_archivoshc = 1;


                        break;
                    }
                }
            },
            cerrarModal(accion, data = []){
                switch(accion){
                    case 'pacientes': {

                        // Variables
                        this.modal = 0;
                        this.tituloModal = '';
                        this.tipoAccion = 0;
                        this.error = 0;
                        this.errors = [];

                        // Campos
                        this.reiniciaVaribles();

                        break;
                    }
                    case 'ficha_quiropraxia': {
                        this.modalFichaQuiropraxia = 0;
                        this.tituloModalFichaQuiropraxia = '';

                        this.quiropraxia_id = 0;
                        this.quiropraxia_nacimiento = 0;
                        this.quiropraxia_nacimiento_descripcion = '';
                        this.quiropraxia_accidentes = 0;
                        this.quiropraxia_accidentes_descripcion = '';
                        this.quiropraxia_estres = 0;
                        this.quiropraxia_estres_descripcion = '';
                        this.quiropraxia_dormir = 0;
                        this.quiropraxia_dormir_descripcion = '';
                        this.quiropraxia_cirugia = 0;
                        this.quiropraxia_cirugia_descripcion = '';
                        this.quiropraxia_quiropraxia = 0;
                        this.quiropraxia_quiropraxia_descripcion = '';
                        this.quiropraxia_dolor_hombros = 0;
                        this.quiropraxia_restriccion_movimientos = '';
                        this.quiropraxia_dolor_cabeza = 0;
                        this.quiropraxia_dolor_cuello = 0;
                        this.quiropraxia_nauseas = 0;
                        this.quiropraxia_ciatica = 0;
                        this.quiropraxia_mal_humor = 0;
                        this.quiropraxia_cancer = 0;
                        this.quiropraxia_dolor_brazo = 0;
                        this.quiropraxia_nerviosismo = 0;
                        this.quiropraxia_dolor_pecho = 0;
                        this.quiropraxia_enfermedad_cardiaca = 0;
                        this.quiropraxia_debilidad_muscular = 0;
                        this.quiropraxia_convulsiones = 0;
                        this.quiropraxia_descanso_inadecuado = 0;
                        this.quiropraxia_cansancio = 0;
                        this.quiropraxia_accidente_cerebrovascular = 0;
                        this.quiropraxia_difucultad_audicion = 0;
                        this.quiropraxia_molestias_mestruales = 0;
                        this.quiropraxia_dolor_lumbar = 0;
                        this.quiropraxia_problemas_caminar = 0;
                        this.quiropraxia_hormigueo_extremidades = 0;
                        this.quiropraxia_mareo_vertigo = 0;
                        this.quiropraxia_contractura_muscular = 0;
                        this.quiropraxia_observacion = '';

                        break;
                    }
                    case 'historias_clinicas': {
                        this.modal_hc = 0;
                        this.tipoAccion_hc = 0;
                        this.tituloModal_hc = '';
                        this.visualizacion_hc = 0;
                        this.id_paciente_hc = 0;
                        this.paciente_hc = '';

                        this.arrayCampos_hc = '';
                        this.pagination_hc = {
                            'total': 0,
                            'current_page': 0,
                            'per_page': 0,
                            'last_page': 0,
                            'first_item': 0,
                            'last_item': 0,
                        };
                        this.ultimo_turno_hc = '';
                        this.observacion_paciente_hc = '';
                        this.texto_hc = '';

                        this.reiniciaVariblesHC();

                        break;
                    }
                    case 'historicas_clinicas_abm': {
                        this.modal_hc = 1;
                        this.tipoAccion_hc = 0;

                        this.error = 0;
                        this.errors = [];

                        this.reiniciaVariblesHC();

                        break;
                    }
                    case 'historicas_clinicas_abm_pregunta': {
                        swal.fire({
                            title: 'Esta a punto de salir sin guardar la HC, Desea guardar la información?',
                            //text: "You won't be able to revert this!",
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonText: 'Si, Guardar y Salir!',
                            cancelButtonText: 'No, Salir sin Guardar!',
                            customClass: {
                                confirmButton: 'btn btn-success',
                                cancelButton: 'btn btn-danger'
                            },
                            buttonsStyling: false,
                            reverseButtons: true,
                            target: document.getElementById('modalInsertUpdateHistoriaClinica')
                        }).then((result) => {
                            if (result.isConfirmed) {
                                this.insertCampos_hc();
                                
                            } else if (result.dismiss === swal.DismissReason.cancel) {
                                this.modal_hc = 1;
                                this.tipoAccion_hc = 0;
                                
                                this.error = 0;
                                this.errors = [];

                                this.reiniciaVariblesHC();

                                swal.fire({
                                    title: "Atencion!",
                                    text: "No se guardo la información ingresada en la HC",
                                    icon: "info",
                                    target: document.getElementById("modalHistoriaClinica"),
                                });
                            }
                        })

                        break;
                    }
                    case 'conceptos_hc' :{
                        this.modal_hc = 2;
                        this.descripcion_conceptoshc = '';
                        this.nota_conceptoshc = '';
                        this.index_conceptoshc = 0;

                        break;
                    }
                    case 'rutinas_hc' :{
                        this.modal_hc = 2;
                        this.index_tecnicashc = 0;
                        this.descripcion_tecnicashc = '';
                        this.lunes_tecnicashc = false;
                        this.martes_tecnicashc = false;
                        this.miercoles_tecnicashc = false;
                        this.jueves_tecnicashc = false;
                        this.viernes_tecnicashc = false;
                        this.sabado_tecnicashc = false;
                        this.domingo_tecnicashc = false;
                        this.nota_tecnicashc = '';
                        this.lunes_orden_tecnicashc = 0;
                        this.martes_orden_tecnicashc = 0;
                        this.miercoles_orden_tecnicashc = 0;
                        this.jueves_orden_tecnicashc = 0;
                        this.viernes_orden_tecnicashc = 0;
                        this.sabado_orden_tecnicashc = 0;
                        this.domingo_orden_tecnicashc = 0;

                        break;
                    }
                    case 'archivos_hc' :{
                        this.modal_hc = 2;
                        this.nuevo_archivoshc = false;
                        this.archivoshc = null;
                        this.tipo_archivoshc = 0;
                        this.titulo_archivoshc = '';

                        break;
                    }
                }
            },
            reiniciaVaribles(){
                this.id = 0;
                this.ficha = 0;
                this.apellido = '';
                this.nombre = '';
                this.dni = 0;
                this.id_localidad = 0;
                this.localidad = '';
                this.domicilio = '';
                this.fecha_nacimiento = '';
                this.genero = 0;
                this.fecha_alta = '';
                this.e_mail = '';
                this.telefono = '';
                this.celular = '';
                this.id_obra_social_1 = 0;
                this.nro_afiliado_1 = ' ';
                this.nro_plan_1 = ' ';
                this.id_obra_social_2 = 0;
                this.nro_afiliado_2 = '';
                this.nro_plan_2 = '';
                this.id_condicion_iva_empresa = 0;
                this.cuit = '';
                this.id_paciente_recomendacion = 0;
                this.id_paciente_profesion = 0;
                this.paciente_suma = 0;
                this.id_paciente_suma = 0;
                this.paciente_suma_nombre = '';
                this.activo = 0;
                this.activo_web = 0;
                this.leyenda_obra_social_1 = '';
                this.leyenda_obra_social_2 = '';
                this.id_pais = 0;
                this.id_medico_cabecera = 0;
                this.id_pais_codigo_area = 0;
                this.whatsapp_titular = 0;
                this.observacion = '';

                this.arrayPacientesSuma = [];
                this.arrayLocalidades = [];
                this.arrayPacientesACargo = [];

            },
            reiniciaVariblesHC(){
                this.id_hc = 0;
                this.id_turnos_lineas_hc = 0;
                this.turnos_lineas_hc = '';
                this.fecha_hc = '';
                this.descripcion_hc = '';
                this.observacion_hc = '';
                this.leg_checks_pierna_derecha_hc = 0;
                this.leg_checks_pierna_izquierda_hc = 0;
                this.portal_paciente_hc = 0;
                

                this.id_conceptoshc = 0;
                this.id_tecnicashc = 0;
                this.id_historia_clinica_tecnica_etapa_tecnicashc = 0;
                this.arrayConceptosHC_Linea = [];
                this.arrayTecnicasHC_Linea = [];
                this.arrayArchivosHC_Linea = [];

                if (this.general_tipo_sistema == 3) {
                    this.arrayTecnicasHC = [];
                }
            },
            selectLocalidades(search, loading){
                if (search.length) {
                    this.arrayLocalidades = [];
                    let me = this;

                    loading(true)
                    var url = this.ruta + '/localidades/select?id_pais='+this.id_pais+'&filtro='+search;
                    axios.get(url).then(function (response) {
                        let respuesta = response.data;
                        q: search
                        me.arrayLocalidades = respuesta.localidades;
                        loading(false)
                        //console.log(response);
                    }).catch(function (error) {
                        console.log(error);
                        //alert(error);
                    });
                }
            },
            getDatosLocalidad(val1){
                let me = this;
                me.loading = true;

                // CONTROLA 
                if (val1 == null) {
                    me.id_localidad = 0;
                    me.localidad = '';
                } else {
                    me.id_localidad = val1.id;
                    me.localidad = val1.descripcion;
                }

            },
            getFichaPacienteFaltante(){
                this.ficha = 0;

                let me = this;
                var url = this.ruta + '/pacientes/ficha_faltante';
                axios.get(url).then(function (response) {
                    me.ficha = response.data.ficha[0]['pacientes_ficha'];
                    //console.log(response);
                }).catch(function (error) {
                    console.log(error);
                    //alert(error);
                });
            },
            selectObraSocial(){
                this.arrayObraSocial1 = [];
                this.arrayObraSocial2 = [];

                let me = this;
                var url = this.ruta + '/obra_social/select';
                axios.get(url).then(function (response) {
                    me.arrayObraSocial1 = response.data.select;
                    me.arrayObraSocial2 = response.data.select;
                    //console.log(response);
                }).catch(function (error) {
                    console.log(error);
                    //alert(error);
                });
            },
            selectProfesiones(){
                this.arrayProfesiones = [];

                let me = this;
                var url = this.ruta + '/pacientes_profesiones/select';
                axios.get(url).then(function (response) {
                    me.arrayProfesiones = response.data.select;
                    //console.log(response);
                }).catch(function (error) {
                    console.log(error);
                    //alert(error);
                });
            },
            selectRecomendaciones(){
                this.arrayRecomendaciones = [];

                let me = this;
                var url = this.ruta + '/pacientes_recomendaciones/select';
                axios.get(url).then(function (response) {
                    me.arrayRecomendaciones = response.data.select;
                    //console.log(response);
                })
                    .catch(function (error) {
                        console.log(error);
                        //alert(error);
                });
            },
            selectConceptosHC(){
                this.arrayConceptosHC = [];

                let me = this;
                var url = this.ruta + '/historias_clinicas_conceptos/select';
                axios.get(url).then(function (response) {
                    me.arrayConceptosHC = response.data.select;
                    //console.log(response);
                }).catch(function (error) {
                    console.log(error);
                    //alert(error);
                });
            },
            selectTecnicasHC(parOrigen){
                let me = this;
                this.arrayTecnicasHC = [];

                if ((parOrigen == 1 && this.general_tipo_sistema !=3 ) || parOrigen == 2){
                    if (parOrigen == 2){
                        this.id_tecnicashc = 0;
                    }

                    var url = this.ruta + '/historias_clinicas_tecnicas/select?tipo_sistema='+this.general_tipo_sistema+'&id_etapa='+this.id_historia_clinica_tecnica_etapa_tecnicashc;
                    axios.get(url).then(function (response) {
                        me.arrayTecnicasHC = response.data.select;
                        //console.log(response);
                    }).catch(function (error) {
                        console.log(error);
                        //alert(error);
                    });
                }
            },
            GetFicha_Quiropraxia(par){
                let me = this;
                var url = this.ruta + '/ficha_quiropraxia/get?id_paciente='+par;

                axios.get(url).then(function (response) {
                    me.quiropraxia_id = response.data.ficha_quiropraxia[0].id;
                    me.quiropraxia_nacimiento = response.data.ficha_quiropraxia[0].nacimiento;
                    me.quiropraxia_nacimiento_descripcion = response.data.ficha_quiropraxia[0].nacimiento_descripcion;
                    me.quiropraxia_accidentes = response.data.ficha_quiropraxia[0].accidentes;
                    me.quiropraxia_accidentes_descripcion = response.data.ficha_quiropraxia[0].accidentes_descripcion;
                    me.quiropraxia_estres = response.data.ficha_quiropraxia[0].estres;
                    me.quiropraxia_estres_descripcion = response.data.ficha_quiropraxia[0].estres_descripcion;
                    me.quiropraxia_dormir = response.data.ficha_quiropraxia[0].dormir;
                    me.quiropraxia_dormir_descripcion = response.data.ficha_quiropraxia[0].dormir_descripcion;
                    me.quiropraxia_cirugia = response.data.ficha_quiropraxia[0].cirugia;
                    me.quiropraxia_cirugia_descripcion = response.data.ficha_quiropraxia[0].cirugia_descripcion;
                    me.quiropraxia_quiropraxia = response.data.ficha_quiropraxia[0].quiropraxia;
                    me.quiropraxia_quiropraxia_descripcion = response.data.ficha_quiropraxia[0].quiropraxia_descripcion;
                    me.quiropraxia_dolor_hombros = response.data.ficha_quiropraxia[0].dolor_hombros;
                    me.quiropraxia_restriccion_movimientos = response.data.ficha_quiropraxia[0].restriccion_movimientos;
                    me.quiropraxia_dolor_cabeza = response.data.ficha_quiropraxia[0].dolor_cabeza;
                    me.quiropraxia_dolor_cuello = response.data.ficha_quiropraxia[0].dolor_cuello;
                    me.quiropraxia_nauseas = response.data.ficha_quiropraxia[0].nauseas;
                    me.quiropraxia_ciatica = response.data.ficha_quiropraxia[0].ciatica;
                    me.quiropraxia_mal_humor = response.data.ficha_quiropraxia[0].mal_humor;
                    me.quiropraxia_cancer = response.data.ficha_quiropraxia[0].cancer;
                    me.quiropraxia_dolor_brazo = response.data.ficha_quiropraxia[0].dolor_brazo;
                    me.quiropraxia_nerviosismo = response.data.ficha_quiropraxia[0].nerviosismo;
                    me.quiropraxia_dolor_pecho = response.data.ficha_quiropraxia[0].dolor_pecho;
                    me.quiropraxia_enfermedad_cardiaca = response.data.ficha_quiropraxia[0].enfermedad_cardiaca;
                    me.quiropraxia_debilidad_muscular = response.data.ficha_quiropraxia[0].debilidad_muscular;
                    me.quiropraxia_convulsiones = response.data.ficha_quiropraxia[0].convulsiones;
                    me.quiropraxia_descanso_inadecuado = response.data.ficha_quiropraxia[0].descanso_inadecuado;
                    me.quiropraxia_cansancio = response.data.ficha_quiropraxia[0].cansancio;
                    me.quiropraxia_accidente_cerebrovascular = response.data.ficha_quiropraxia[0].accidente_cerebrovascular;
                    me.quiropraxia_difucultad_audicion = response.data.ficha_quiropraxia[0].difucultad_audicion;
                    me.quiropraxia_molestias_mestruales = response.data.ficha_quiropraxia[0].molestias_mestruales;
                    me.quiropraxia_dolor_lumbar = response.data.ficha_quiropraxia[0].dolor_lumbar;
                    me.quiropraxia_problemas_caminar = response.data.ficha_quiropraxia[0].problemas_caminar;
                    me.quiropraxia_hormigueo_extremidades = response.data.ficha_quiropraxia[0].hormigueo_extremidades;
                    me.quiropraxia_mareo_vertigo = response.data.ficha_quiropraxia[0].mareo_vertigo;
                    me.quiropraxia_contractura_muscular = response.data.ficha_quiropraxia[0].contractura_muscular;
                    me.quiropraxia_observacion = response.data.ficha_quiropraxia[0].observacion;
                    //console.log(response);
                }).catch(function (error) {
                    console.log(error);
                    //alert(error);
                });
            },
            updateCamposFichaQuiropraxia(){
                this.error = 0;
                this.errors = [];

                let me = this;

                axios.put(this.ruta + '/ficha_quiropraxia/update',{
                    'id' : this.quiropraxia_id,
                    'nacimiento' : this.quiropraxia_nacimiento,
                    'nacimiento_descripcion' : this.quiropraxia_nacimiento_descripcion,
                    'accidentes' : this.quiropraxia_accidentes,
                    'accidentes_descripcion' : this.quiropraxia_accidentes_descripcion,
                    'estres' : this.quiropraxia_estres,
                    'estres_descripcion' : this.quiropraxia_estres_descripcion,
                    'dormir' : this.quiropraxia_dormir,
                    'dormir_descripcion' : this.quiropraxia_dormir_descripcion,
                    'cirugia' : this.quiropraxia_cirugia,
                    'cirugia_descripcion' : this.quiropraxia_cirugia_descripcion,
                    'quiropraxia' : this.quiropraxia_quiropraxia,
                    'quiropraxia_descripcion' : this.quiropraxia_quiropraxia_descripcion,
                    'dolor_hombros' : this.quiropraxia_dolor_hombros,
                    'restriccion_movimientos' : this.quiropraxia_restriccion_movimientos,
                    'dolor_cabeza' : this.quiropraxia_dolor_cabeza,
                    'dolor_cuello' : this.quiropraxia_dolor_cuello,
                    'nauseas' : this.quiropraxia_nauseas,
                    'ciatica' : this.quiropraxia_ciatica,
                    'mal_humor' : this.quiropraxia_mal_humor,
                    'cancer' : this.quiropraxia_cancer,
                    'dolor_brazo' : this.quiropraxia_dolor_brazo,
                    'nerviosismo' : this.quiropraxia_nerviosismo,
                    'dolor_pecho' : this.quiropraxia_dolor_pecho,
                    'enfermedad_cardiaca' : this.quiropraxia_enfermedad_cardiaca,
                    'debilidad_muscular' : this.quiropraxia_debilidad_muscular,
                    'convulsiones' : this.quiropraxia_convulsiones,
                    'descanso_inadecuado' : this.quiropraxia_descanso_inadecuado,
                    'cansancio' : this.quiropraxia_cansancio,
                    'accidente_cerebrovascular' : this.quiropraxia_accidente_cerebrovascular,
                    'difucultad_audicion' : this.quiropraxia_difucultad_audicion,
                    'molestias_mestruales' : this.quiropraxia_molestias_mestruales,
                    'dolor_lumbar' : this.quiropraxia_dolor_lumbar,
                    'problemas_caminar' : this.quiropraxia_problemas_caminar,
                    'hormigueo_extremidades' : this.quiropraxia_hormigueo_extremidades,
                    'mareo_vertigo' : this.quiropraxia_mareo_vertigo,
                    'contractura_muscular' : this.quiropraxia_contractura_muscular,
                    'observacion' : this.quiropraxia_observacion
                }).then(function (response){
                    me.cerrarModal('ficha_quiropraxia');

                }).catch(function (error) {
                    me.error = 1;
                    me.errors = error.response.data.errors;
                });
            },
            getConceptosHC(){
                let me = this;
                me.error = 0;
                me.errors = [];

                var windex = document.formHistoriaClinicaInsertUpdate.selectIdConceptosHC.selectedIndex-1;

                if (me.arrayConceptosHC.length > 0) {
                    var ret=false;
                    for (var i=0;i<this.arrayConceptosHC_Linea.length;i++){
                        if (this.arrayConceptosHC_Linea[i].id_historia_clinica_concepto==me.id_conceptoshc){
                            ret=true;
                        }
                    }

                    if (ret == true){
                        me.error = 1;
                        me.errors.push({Error: "El concepto ya fue cargada"});
                    } else {
                        me.arrayConceptosHC_Linea.push({
                            id : 0,
                            id_historia_clinica_concepto : me.id_conceptoshc,
                            descripcion_historia_clinica_concepto : me.arrayConceptosHC[windex].descripcion,
                            nota : me.arrayConceptosHC[windex].nota,
                            tipo_historia_clinica_concepto : me.arrayConceptosHC[windex].tipo
                        });
                    } 
                }
            },
            dropConceptosHC(par){
                let me = this;

                me.arrayConceptosHC_Linea.splice(par, 1); 
            },
            updateConceptosHCLinea(){
                let me = this;
                
                me.arrayConceptosHC_Linea[me.index_conceptoshc].nota = me.nota_conceptoshc;
                me.cerrarModal('conceptos_hc');
            },
            getTecnicasHC(){
                let me = this;
                me.error = 0;
                me.errors = [];

                var windex = document.formHistoriaClinicaInsertUpdate.selectIdTecnicasHC.selectedIndex-1;

                if (this.general_tipo_sistema != 3){
                    var wdescripcion_historia_clinica_tecnica_etapa = '';
                } else {
                    var wdescripcion_historia_clinica_tecnica_etapa = me.arrayHCTecnicasEtapas[document.formHistoriaClinicaInsertUpdate.selectIdTecnicasEtapaHC.selectedIndex-1].descripcion;
                }

                if (me.arrayTecnicasHC.length > 0) {
                    var ret=false;
                    for (var i=0;i<this.arrayTecnicasHC_Linea.length;i++){
                        if (this.arrayTecnicasHC_Linea[i].id_historia_clinica_tecnica==me.id_tecnicashc){
                            ret=true;
                        }
                    }

                    if (ret == true){
                        me.error = 1;
                        me.errors.push({Error: "La tecnica ya fue cargada"});
                    } else {
                        me.arrayTecnicasHC_Linea.push({
                            id : 0,
                            id_historia_clinica_tecnica : me.id_tecnicashc,
                            descripcion_historia_clinica_tecnica : me.arrayTecnicasHC[windex].descripcion,
                            tipo_archivo : me.arrayTecnicasHC[windex].tipo_archivo,
                            lunes : false,
                            martes : false,
                            miercoles : false,
                            jueves : false,
                            viernes : false,
                            sabado : false,
                            domingo : false,
                            nota : '',
                            lunes_orden : 0,
                            martes_orden : 0,
                            miercoles_orden : 0,
                            jueves_orden : 0,
                            viernes_orden : 0,
                            sabado_orden : 0,
                            domingo_orden : 0,
                            id_historia_clinica_tecnica_etapa : me.id_historia_clinica_tecnica_etapa_tecnicashc,
                            descripcion_historia_clinica_tecnica_etapa : wdescripcion_historia_clinica_tecnica_etapa
                        });
                    } 
                }
            },
            dropTecnicasHC(par){
                let me = this;

                me.arrayTecnicasHC_Linea.splice(par, 1); 
            },
            updateTecnicasHC(){
                let me = this;
                
                me.arrayTecnicasHC_Linea[me.index_tecnicashc].lunes = me.lunes_tecnicashc;
                me.arrayTecnicasHC_Linea[me.index_tecnicashc].martes = me.martes_tecnicashc;
                me.arrayTecnicasHC_Linea[me.index_tecnicashc].miercoles = me.miercoles_tecnicashc;
                me.arrayTecnicasHC_Linea[me.index_tecnicashc].jueves = me.jueves_tecnicashc;
                me.arrayTecnicasHC_Linea[me.index_tecnicashc].viernes = me.viernes_tecnicashc;
                me.arrayTecnicasHC_Linea[me.index_tecnicashc].sabado = me.sabado_tecnicashc;
                me.arrayTecnicasHC_Linea[me.index_tecnicashc].domingo = me.domingo_tecnicashc;
                me.arrayTecnicasHC_Linea[me.index_tecnicashc].nota = me.nota_tecnicashc;
                me.arrayTecnicasHC_Linea[me.index_tecnicashc].lunes_orden = me.lunes_orden_tecnicashc;
                me.arrayTecnicasHC_Linea[me.index_tecnicashc].martes_orden = me.martes_orden_tecnicashc;
                me.arrayTecnicasHC_Linea[me.index_tecnicashc].miercoles_orden = me.miercoles_orden_tecnicashc;
                me.arrayTecnicasHC_Linea[me.index_tecnicashc].jueves_orden = me.jueves_orden_tecnicashc;
                me.arrayTecnicasHC_Linea[me.index_tecnicashc].viernes_orden = me.viernes_orden_tecnicashc;
                me.arrayTecnicasHC_Linea[me.index_tecnicashc].sabado_orden = me.sabado_orden_tecnicashc;
                me.arrayTecnicasHC_Linea[me.index_tecnicashc].domingo_orden = me.domingo_orden_tecnicashc;

                me.cerrarModal('rutinas_hc');
            },
            copiaHistoriaClinica(data = []){
                let me = this;

                swal.fire({
                    title: 'Desea copiar el registro seleccionado?',
                    //text: "You won't be able to revert this!",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Si, Aceptar!',
                    cancelButtonText: 'No, cancelar!',
                    customClass: {
                        confirmButton: 'btn btn-success',
                        cancelButton: 'btn btn-danger'
                    },
                    buttonsStyling: false,
                    reverseButtons: true,
                    target: document.getElementById('modalHistoriaClinica')
                }).then((result) => {
                    if (result.isConfirmed) {
                        me.modal_hc = 2;
                        me.tipoAccion_hc = 1;

                        me.id_hc = 0;
                        me.id_turnos_lineas_hc = 0;
                        me.turnos_lineas_hc = '';
                        me.fecha_hc = Moment().format('DD/MM/YYYY');
                        me.descripcion_hc = data['descripcion'];
                        me.observacion_hc = data['observacion'];
                        me.leg_checks_pierna_derecha_hc = data['leg_checks_pierna_derecha'];
                        me.leg_checks_pierna_izquierda_hc = data['leg_checks_pierna_izquierda'];
                        me.portal_paciente_hc = 1;

                        me.getLineas_hc(data['id']);

                    } else if (result.dismiss === swal.DismissReason.cancel) {
                        // Mensaje para mostrar un mesnaje
                    }
                })
            },
            habilitaDesabilitaWebHistoriaClinica(parId, ParPortal, parIndex){
                let me = this;
                swal.fire({
                    title: 'Desea cambiar el estado de visualizacion de la HC en el portal del paciente?',
                    //text: "You won't be able to revert this!",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Si, Aceptar!',
                    cancelButtonText: 'No, cancelar!',
                    customClass: {
                        confirmButton: 'btn btn-success',
                        cancelButton: 'btn btn-danger'
                    },
                    buttonsStyling: false,
                    reverseButtons: true,
                    target: document.getElementById('modalHistoriaClinica')
                }).then((result) => {
                    if (result.isConfirmed) {
                        axios.put(this.ruta + '/historias_clinicas/update_portal_paciente',{
                            'id': parId,
                            'portal_paciente': ParPortal
                        }).then(function (response) {
                            for (var i = 0; i < me.arrayCampos_hc.length; i++) {
                                if (me.arrayCampos_hc[i].id == parId) {
                                    if (ParPortal == 1) {
                                        me.arrayCampos_hc[i].portal_paciente = 2;
                                    } else {
                                        me.arrayCampos_hc[i].portal_paciente = 1;
                                    }
                                    break;
                                }
                            }
                            //console.log(response);
                        }).catch(function (error) {
                            //console.log(error);

                            swal.fire({
                                title: "Error!",
                                text: "Debido a un error no pudo cambiarse el estado de visualización de la HC",
                                icon: "error",
                                target: document.getElementById("modalHistoriaClinica"),
                            });
                            //alert(error);
                        });
                    } else if (result.dismiss === swal.DismissReason.cancel) {
                        // Mensaje para mostrar un mesnaje
                    }
                })
            },
            getLineas_hc(par){
                let me = this;

                // LINEAS
                me.arrayConceptosHC_Linea = [];
                var url = this.ruta + '/historias_clinicas/get_lineas?id_historia='+par;
                axios.get(url).then(function (response) {
                    me.arrayConceptosHC_Linea = response.data.lineas;
                    //console.log(response);
                }).catch(function (error) {
                        console.log(error);
                        //alert(error);
                });

                // TECNICAS (SOLO QUIROPRAXIA)
                me.arrayTecnicasHC_Linea = [];
                var url = this.ruta + '/historias_clinicas/get_tecnicas?id_historia='+par;
                axios.get(url).then(function (response) {
                    me.arrayTecnicasHC_Linea = response.data.tecnicas;
                    //console.log(response);
                }).catch(function (error) {
                    console.log(error);
                    //alert(error);
                });

                // ARCHIVOS
                me.arrayArchivosHC_Linea = [];
                var url = this.ruta + '/historias_clinicas/get_archivos?id_historia='+par;
                axios.get(url).then(function (response) {
                    me.arrayArchivosHC_Linea = response.data.archivos;
                    //console.log(response);
                }).catch(function (error) {
                    console.log(error);
                    //alert(error);
                });
            },
            impresionHC(parModo, parId){
                let me = this;

                switch(parModo){
                    case 'individual': {
                        window.open(this.ruta + "/historias_clinicas/listado_individual/" + this.id_paciente_hc + "/" + parId, "_blank")
                        break;
                    }

                    case 'general': {
                        window.open(this.ruta + "/historias_clinicas/listado_general/" + this.id_paciente_hc + "/01-01-1900/31-12-9999", "_blank")
                        break;
                    }

                    case 'PreVisualizacionRutina' :{
                        /*const matrixString = JSON.stringify(this.arrayTecnicasHC_Linea);
                        var url = this.ruta + '/historias_clinicas/listado_pacientes_historias_clinicas_tecnicas_rutina_previsualizacion?id_paciente=' +  this.id_paciente_hc +'&fecha=' + this.fecha_hc +'&descripcion=' + this.descripcion_hc + '&observacion=' + this.observacion_hc + '&arrayRutina=' + matrixString;
                        axios.get(url).then(function (response){
                            //me.arrayTecnicasHC_Linea = response.data.tecnicas;
                            console.log(response);
                        }).catch(function (error) {
                            console.log(error);
                            //alert(error);
                        });

                        //window.open(url, "_blank")*/
                        break;
                    }

                    case 'VisualizacionRutina' :{
                        window.open(this.ruta + "/historias_clinicas/listado_pacientes_historias_clinicas_tecnicas_rutina/" +parId, "_blank")
                        break;
                    }
                }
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
            selectPacientesSuma(search, loading){
                if (search.length) {
                    let me = this;
                    this.arrayPacientesSuma = [];
                    loading(true)

                    var url = this.ruta + '/pacientes/select?filtro='+search;
                    axios.get(url).then(function (response) {
                        let respuesta = response.data;
                        q: search
                        me.arrayPacientesSuma = respuesta.pacientes;
                        loading(false)
                        //console.log(response);
                    }).catch(function (error) {
                        console.log(error);
                        //alert(error);
                    });
                }
            },
            getDatosPacienteSuma(val1){
                let me = this;
                me.loading = true;
                me.id_paciente_suma = 0;
                me.paciente_suma_nombre = '';

                // CONTROLA 
                if (val1 != null) {
                    me.id_paciente_suma = val1.id;
                    me.paciente_suma_nombre = val1.paciente;
                }
            },
            selectPaises(){
                let me = this;
                
                var url = this.ruta + '/paises/select';
                axios.get(url).then(function (response) {
                    me.arrayPaises = response.data.select;
                    me.arrayPaisesCodigoArea = response.data.select;
                    //console.log(response);
                }).catch(function (error) {
                    console.log(error);
                    //alert(error);
                });
            },
            selectMedicos(){
                this.arrayMedicos = [];

                let me = this;
                var url = this.ruta + '/medicos/select_all';
                axios.get(url).then(function (response) {
                    me.arrayMedicos = response.data.select;
                    //console.log(response);
                }).catch(function (error) {
                    console.log(error);
                    //alert(error);
                });
            }, 
            selectRolMedico() {
			let me = this;
                var url = this.ruta + "/user/select_rol_medico";
                axios.get(url).then(function (response) {
                    me.user_id_rol = response.data.rol;
                }).catch(function (error) {
                    console.log(error);
                    //alert(error);
                });
            },
            async enviaWhatsapp(par_id, par_pais, par_celular){
                let me = this;

                var wTipoEnvioWhatsApp = 0;

                if (this.parametro_whatsapp == 1) {
                    await Swal.fire({
                        title: "Porque medio quiere enviar el mensaje",
                        icon: "question",
                        showDenyButton: true,
                        showCancelButton: true,
                        confirmButtonText: "WhatsApp Web",
                        confirmButtonColor: "#70B058",
                        denyButtonText: "WhatsApp API",
                        denyButtonColor: "#3085d6",
                        cancelButtonColor: "#F04747",
                        focusConfirm: true,
                        }).then((result) => {
                        /* Read more about isConfirmed, isDenied below */
                        if (result.isConfirmed) {
                            wTipoEnvioWhatsApp = 1;
                        } else if (result.isDenied) {
                            wTipoEnvioWhatsApp = 2;
                        }
                    });
                } else {
                    wTipoEnvioWhatsApp = 1;
                }

                // WHATSAPP WEB
                if (wTipoEnvioWhatsApp == 1) {
                    // Busca el codigo de pais
                    //var wPais = par_pais;
                    //var wPais = wPais.replace('+', '');
            	    //window.open("https://api.whatsapp.com/send?phone="+wPais+par_celular, "_blank")
                    window.open("https://wa.me/"+par_pais+par_celular, "_blank"); 
                }

                // WHATSAPP BUSINESS
                if (wTipoEnvioWhatsApp == 2) {
                    const { value: wwTextWhatsAppAPI }  = await swal.fire({
                        title: 'WhatsApp API:',
                        icon: 'info', 
                        input: 'textarea',
                        inputValue: '',
                        inputLabel: 'Mensaje',
                        //inputPlaceholder: 'Type your message here...',
                        inputAttributes: {
                            'aria-label': ''
                        },
                        showCancelButton: true,
                        cancelButtonColor: "#F04747",
                        confirmButtonColor: "#3085d6",
                        confirmButtonText: "Enviar",
                    });

                    if (wwTextWhatsAppAPI != null) {
                        var wPais = par_pais;
                        var wPais = wPais.replace('+', '');

                        var url = this.ruta + '/send_whatsapp?origen=1&to='+wPais+par_celular+'&body='+wwTextWhatsAppAPI+'&id='+par_id+'&turno=0';
                        axios.get(url).then(function (response) {

                            swal.fire({
                                title: "Enviado!",
                                text: "El Whatsapp fue enviado correctamente!!!",
                                icon: "success",
					        });
                            //console.log(response);
                        }).catch(function (error) {
                            //console.log(error);
                            //alert(error);
                            swal.fire({
                                title: "Error!",
                                text: "Debido a un error no fue posible enviar el mensaje por Whatsapp API",
                                icon: "error",
                            });
                        });
                    }
                }
            },
            async actualizaAgendaWhatsapp(){
                let me = this;

                // Localiza el codigo de area
                var wCodigoArea = '';
                for (var i = 0; this.arrayPaisesCodigoArea.length; i++){
                    if (this.arrayPaisesCodigoArea[i].id == this.id_pais_codigo_area) {
                        var wCodigoArea = this.arrayPaisesCodigoArea[i].codigo_area;
                        break;
                    }
                }
                var wCodigoArea = wCodigoArea.replace('+', '');
                const { value: wNumeroVWA }  = await swal.fire({
                    title: 'Ingrese el codigo extra de WhatsApp ('+wCodigoArea + '_'+this.celular+')',
					icon: 'info', 
                    input: 'number',
                    inputLabel: 'Recuerde controlar el numero de WhatsApp es correcto.',
                    //inputPlaceholder: 'Type your message here...',
                    inputAttributes: {
                        'aria-label': 'Type your message here'
                    },
					target: document.getElementById("modalInsertUpdate")
                });

                axios.put(this.ruta + '/whatsapp/update_number',{
                    'id_paciente' :  this.id,
                    'id_pais_codigo_area' : this.id_pais_codigo_area,
                    'celular' : this.celular,
                    'number_sgt' : wCodigoArea+this.celular,
                    'number_wa': wCodigoArea+wNumeroVWA+this.celular                    
                }).then(function (response){
                    swal.fire({
                        title: "Actualizado!",
                        text: "El proceso se realizó correctamente",
                        icon: "success",
                        target: document.getElementById("modalInsertUpdate"),
                    });

                    me.listarCampos(1, me.busqueda);
                }).catch(function (error) {
                    swal.fire({
                        title: "Error!",
                        text: "Debido a un error no fue posible realizar la actualización",
                        icon: "error",
                        target: document.getElementById("modalInsertUpdate"),
                    });
                });
            },
            accionArchivoHC(parAccion, parIndex){
                switch(parAccion){
                    case 'nuevo': {
                        var wCargaImagenHC = true;

                        if (this.nuevo_archivoshc == true){
                            if (this.titulo_archivoshc == ''){
                                var wCargaImagenHC = false;
                            }
                        } else {
                            var wCargaImagenHC = false;
                        }
                        
                        if (wCargaImagenHC == false){
                            swal.fire({
                                title: "Error!",
                                text: "Debe cargar un archivo valido o poner un titulo al archivo!!!!",
                                icon: "error",
                                target: document.getElementById("modalArchivosHC"),
                            });
                        } else {

                            this.arrayArchivosHC_Linea.push({
                                titulo : this.titulo_archivoshc,
                                tipo_archivo : this.tipo_archivoshc,
                                archivo : this.archivoshc
                            });

                            this.cerrarModal('archivos_hc');
                        }

                        break;
                    }
                    case 'elimina': {
                        this.arrayArchivosHC_Linea.splice(parIndex, 1); 
                            
                        break;
                    }
                    case 'visualiza': {
                        window.open(this.ruta + "/storage/" + this.arrayArchivosHC_Linea[parIndex].path, "_blank");

                        break;
                    }
                }
            },
            selectHCTecnicasEtapas(){
                let me = this;
                this.arrayHCTecnicasEtapas = [];
                
                if (this.general_tipo_sistema == 3) {
                    var url = this.ruta + '/historias_clinicas_tecnicas_etapas/select';
                    axios.get(url).then(function (response) {
                        me.arrayHCTecnicasEtapas = response.data.select;
                        //console.log(response);
                    })
                        .catch(function (error) {
                            console.log(error);
                            //alert(error);
                    });
                }
            },
            selectArchivosHC(event){
                this.nuevo_archivoshc = true;
                this.archivoshc = event.target.files[0];
            },
            impresion_general(){
                window.open(this.ruta + "/pacientes/listado_general", "_blank")
            },
            selectParametrosGenerales(){
                let me = this;

                var url = this.ruta + '/parametros_generales/select';
                axios.get(url).then(function (response) {
                    me.id_obra_social_particular = response.data.select[0]['id_obra_social_particular'];
                    me.id_condicion_iva_cf = response.data.select[0]['id_condicion_iva_empresa_cf'];
                    me.parametro_portal_pacientes = response.data.select[0]['portal_pacientes'];
                    me.parametro_id_pais = response.data.select[0]['id_pais'];
                    me.parametro_whatsapp = response.data.select[0]['whatsapp'];
                    me.archivos_historias_clinicas = response.data.select[0]['archivos_historias_clinicas'];
                    //console.log(response);
                }).catch(function (error) {
                    console.log(error);
                    //alert(error);
                });
            },
        },
        mounted() {
            this.selectParametrosGenerales();
            this.selectObraSocial();
            this.selectConceptosHC();
            this.selectTecnicasHC(1);
            this.selectCondicion_IVA();
            this.selectProfesiones();
            this.selectRecomendaciones();
            this.selectPaises();
            this.selectMedicos();
            this.selectRolMedico();
            this.selectHCTecnicasEtapas();

            this.listarCampos(1, this.busqueda);
        }
    }
</script>