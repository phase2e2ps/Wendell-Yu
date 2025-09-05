$(function(){
	$(document).on('click','#send',function(){
		message = $('#message').val()
		
		$.ajax({
			url:'/chat/controller/dashboard.php?function=sendMessage',
			type: 'post',
			data: {'message' : message},
			dataType: 'json',
			success: function(obj){
				//success`
				card = ""
				for (x in obj){
					card += '<div class="card text-white bg-primary mb-3" style="max-width: 18rem;">'+
					  '<div class="card-header">'+obj[x].username+'</div>'+
					  '<div class="card-body">'+
						'<p class="card-text">'+obj[x].message+'</p>'+
					  '</div>'+
					'</div>'
				}
				$('#messages_container').html(card);
				$('#message').val('')
				
			},
			error:function(err, e, e2){
				console.log("Error: ", e2)
			}
		})
	})










	
})