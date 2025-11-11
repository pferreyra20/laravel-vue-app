
/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require('./bootstrap');

window.$ = window.jQuery = require('jquery');
window.Vue = require('vue').default;

/**
 * Next, we will create a fresh Vue application instance and attach it to
 * the page. Then, you may begin adding components to this application
 * or customize the JavaScript scaffolding to fit your unique needs.
 */

Vue.component('escritorio', require('./components/Escritorio.vue').default);
Vue.component('pacientes', require('./components/Pacientes.vue').default);
Vue.component('pacientes_abonos', require('./components/Pacientes_Abonos.vue').default);
Vue.component('pacientes_abonos_listado', require('./components/Pacientes_Abonos_Listado.vue').default);



Vue.component('roles', require('./components/Roles.vue').default);
Vue.component('notification', require('./components/Notifications.vue').default);
Vue.component('notification_read', require('./components/Notifications_Read.vue').default);

const app = new Vue({
    el: '#app',
    data :{
    	menu : 0,
    	notifications: [],
		general_tipo_forma_pago : 0, 
        general_tipo_sistema : 0,
        general_licencia : 0,
        general_whatsapp : 0,
        general_informacion_detallada_abonos_lineas : 0,
        //ruta: ''
		//ruta: 'http://127.0.0.1/sgt_actualizacion_ultimo/public'
        //ruta: 'https://enormously-next-sculpin.ngrok-free.app/sgt_actualizacion_ultimo/public' 
		ruta: 'https://pronetsiweb.com.ar/sgt_pablo/public'
        //ruta: 'http://192.168.0.254:8088/sgt_actualizacion/public' 
    	
    },
    created(){
    	let me = this;

		// Parametros Generales
		var url = this.ruta + '/parametros_generales/select';
        axios.get(url).then(function (response) {
            me.general_tipo_forma_pago = response.data.select[0]['tipo_forma_pago'];
            me.general_tipo_sistema = response.data.select[0]['tipo_sistema'];

            // Determina si esta activo
            if (response.data.select[0]['estado_licencia'] == 1) { 
                me.general_licencia = 1;
            } else if (response.data.select[0]['estado_licencia'] == 2) {
                if (response.data.select[0]['fecha_licencia'] >= response.data.select[0]['fecha_actual']) {
                    me.general_licencia = 1;
                } else {
                    me.general_licencia = 2;
                }
            } else {
                me.general_licencia = 2;
                //axios.post(me.ruta + '/logout').then(function (response){}).catch(function (error) {});
            }
            me.general_whatsapp = response.data.select[0]['whatsapp'];
            me.general_informacion_detallada_abonos_lineas = response.data.select[0]['informacion_detallada_abonos_lineas'];
            
            //console.log(response);
        }).catch(function (error) {
            console.log(error);
            //Que alert(error);
        });

    	axios.post(this.ruta + '/notification/get').then(function(response){
    		//console.log(response.data);
    		me.notifications = response.data;
    	}).catch(function(error){
    		console.log(error);
    	});

        var userId = $('meta[name="userId"]').attr('content');

        Echo.private('sgt.User.'+userId).notification((notification) =>{
            me.notifications.unshift(notification) ;
        });
    } 
});
