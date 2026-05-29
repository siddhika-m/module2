$(document).ready(function () {
  $('#fetchedData').DataTable();
});

$(".fetch-body").sortable({
    delay: 150,
    stop: function () {
      let taskOrder = [];
      $(".fetch-body tr").each(function () {
        taskOrder.push($(this).data("id"));
      });
      updateTaskOrder(taskOrder);
    }
});
  
function updateTaskOrder(taskOrder) {
  $.ajax({
    type: 'POST',
    url: '/update-order',
    data: {
      order: taskOrder,
    },
    dataType: 'json'
  }).then(function (res) {
    if (res.error) {
      console.error(res.error);
      return;
    } else if (res.status === 'success') {
      console.log("Task order updated successfully!");
    }
  });
}