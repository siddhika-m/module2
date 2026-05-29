/**
 * @file
 * For handling the client-side interactions of the Todo application,
 * including form submissions and dynamic updates to the task list.
*/
$(document).ready(function () {
  let $create = $('#createform');
  let $edit = $('#editform');
  let $editid;
  let $d_order = 1;

  fetchAll();

  /**
   * Handles the submission of the create task form. 
   * @param {Event} e - The form submission event.
   * @returns {void}
   */
  $create.on('submit', function (e) {
    
    e.preventDefault();
    
    clearMessages();
    let $error = $('#create-error');
    let $status = $('#create-res');
    $d_order++; // Increment the order for the new task
    $.ajax({
      type: 'POST',
      url: '/create',
      data: {
        title: $('#create-title').val(),
        order: $d_order
      },
      dataType: 'json'
    }).then(function (res) {
      if (res.error) {
        $error.html(res.error);
        return;
      } else if(res.status === 'success'){
        $status.html("Task created!");
        fetchAll();
        $create[0].reset(); // Reset form values
        $error.html('');
      }
    });
  });

  /**
   * Handles the click event on the edit button for a task.
   * @param {Event} e - The click event on the edit button.
   * @returns {void}
   */
  $(document).on('click', '.editbtn', function (e) { 
    e.preventDefault(); 
    $edit.css('display', 'block');
    $editid = $(this).data('id'); 
  }); 

  /**
   * Handles the submission of the edit task form.
   * @param {Event} e - The form submission event.
   * @returns {void}
   */
  $edit.on('submit', function (e) { 
    e.preventDefault(); 
    clearMessages(); 

    let $error = $('.edit-error'); 
    let $status = $('.edit-res'); 

    $.ajax({ 
        type: 'POST', 
        url: '/edit', 
        data: { 
            id: $editid, 
            title: $('#edit-title').val(), 
        }, 
        dataType: 'json' 
    }).then(function (res) { 
        if (res.error) { 
            $error.html(res.error); 
            return; 
        } 
        
        if (res.status === 'success') { 
            $status.html("Task updated!"); 
            fetchAll(); 
            $edit.css('display', 'none');
            $error.html(''); 
        } 
    }); 
});

  
/**
 * Checks if the task is done or not and updates the status accordingly.
 * @param {Event} e - The click event on the check button.
 * @returns {void}
*/
  $(document).on('click', '.checkbtn', function (e) {
    e.preventDefault();

    clearMessages();

    let $id = $(this).data('id');
    let $check = $(this).data('check');

    let $status = $('.check-res');
    let $error = $('.check-error');

    $.ajax({
      type: 'POST',
      url: '/toggle',
      data: {
        id: $id,
        check_done: $check
      },
      dataType: 'json'
    }).then(function (res) {
      if (res.error) {
        $error.html(res.error);
        return;
      } else if (res.status === 'success') {
        $status.html("Task updated!");
        fetchAll();
      }
    });
  });

  /**
   * Handles the click event on the delete button for a task.
   * @param {Event} e - The click event on the delete button.
   * @returns {void}
   */
  $(document).on('click', '.dbtn', function (e) {
    e.preventDefault();

    clearMessages();

    let $id = $(this).data('id'); 

    let $error = $('.delete-error');
    let $status = $('#delete-res');
    
    $.ajax({
      type: 'POST',
      url: '/delete',
      data: {
        id: $id,
      },
      dataType: 'json'
    }).then(function (res) {
      if (res.error) {
        $error.html(res.error);
        return;
      } else if (res.status === 'success') {
        $status.html("Task deleted!")
        fetchAll();
        $error.html('');
      }
    });
  });

  /**
   * Fetch all tasks from the server and update the task list display.
   * @returns {void}
   */
  function fetchAll() {

    let $error = $('#fetch-error');
    let $display = $('#fetchedData tbody');
    $.ajax({
      type: 'POST',
      url: '/fetch',
    }).then(function (res) {
      if (res.error) {
        $display.html(res.result);
        $error.html(res.error);
        return;
      } else if (res.status === 'success') {
        $display.html(res.result);
        $error.html('');
      }
    });
  }

  /**
   * Clears all error and status messages from the UI.
   * @returns {void}
   */
  function clearMessages() {
    $('#create-error').html('');
    $('#create-res').html('');

    $('.check-error').html('');
    $('.check-res').html('');

    $('#delete-error').html('');
    $('#delete-res').html('');

    $('#fetch-error').html('');
  }
  
});