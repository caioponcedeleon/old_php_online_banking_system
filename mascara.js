// JavaScript Document
//adiciona mascara de cartao
function MascaraCartao(ncartao){
		if(mascaraInteiro(ncartao)==false){
		event.returnValue = false;
	}	
	return formataCampo(ncartaoo, '0000-0000-0000-0000', event);
}
//valida Cartao
function Validacartao(ncartao){
	exp = /\d{4}\-\d{4}\-\d{4}\-\d{4}/
	if(!exp.test(ncartao.value))
		alert('Numero de Cartao Invalido!');		
}