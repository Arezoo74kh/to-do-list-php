<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="UTF-8">
    <title><?= SITE_TITLE  ?></title>
    <link rel="stylesheet" href="assets/css/style.css">

  </head>
    
  <body>
  <div class="page">
  <div class="pageHeader">
    <div class="title">Dashboard</div>
    <div class="userPanel"><i class="fa fa-chevron-down"></i><span class="username">John Doe </span><img src="https://s3.amazonaws.com/uifaces/faces/twitter/kolage/73.jpg" width="40" height="40"/></div>
  </div>
  <div class="main">
    <div class="nav">
      <div class="searchbox">
        <div><i class="fa fa-search"></i>
          <input type="search" placeholder="Search"/>
        </div>
      </div>
      <div class="menu">
        <div class="title">Folders</div>
        <ul class="folders">
          <li class="<?= isset($_GET['folder_id']) ? '' : 'active';?>">
          <a href="<?= site_url() ?>" style="text-decoration-line: none;"><i class="fa fa-folder"></i>All Folders</li></a>
          <?php foreach($folders as $folder):?> 
            <?php $isActive = isset($_GET['folder_id']) && $_GET['folder_id'] == $folder->id; ?>
          <li class="<?= $isActive ? 'active' : '' ;?>">
          <a href="<?= site_url("?folder_id= $folder->id") ?>" style="text-decoration-line: none;color : <?= $isActive ? '#79BC46' : '#54B9CD' ?>;">
            <i class="fa fa-folder"></i><?= $folder->name ?></a>
          <a class = "remove" href="<?= site_url("?delete_folder=$folder->id") ?>" onclick="return confirm('Are you sure to delete this item?\n <?= $folder->name ?>');">x</a>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div>
        <input type="text" id="addFolderInput" style="padding: 3px 10px; border-radius: 3px; border: 1px solid rgb(187, 186, 186); width: 65%; margin-left:3%; " id="newFolderInput" placeholder="Add New Folder"/>
        <button class="clickable" id="addFolderBtn" style="padding: 3px 10px; border-radius: 3px; border: 1px solid rgb(187, 186, 186);">+</button>
      </div>
    </div>
    <div class="view">
      <div class="viewHeader">
        <div class="title" style="width: 50%;">
        <input type="text" id="addTaskInput" style="padding: 3px 10px; border-radius: 3px; border: 1px solid rgb(187, 186, 186); width: 100%; margin-left:3%;line-height:30px " placeholder="Add New Task" data-listener-added_f798b2e9="true">
        </div>
        <div class="functions">
          <div class="button active">Add New Task</div>
          <div class="button">Completed</div>
        </div>
      </div>
      <div class="content">
        <div class="list">
          <div class="title">Today</div>
          <ul>
            <?php if (sizeof($tasks) > 0):?>
            <?php foreach($tasks as $task):?>
            <li class="<?= $task->is_done ? 'checked' : ''; ?>">
              <i data-taskId="<?= $task->id ?>" class=" isDone clickable fa <?= $task->is_done ? 'fa-check-square-o' : 'fa-square-o'; ?>"></i><span><?= $task->title ?></span>
              <a class = "remove" href="?delete_task=<?= $task->id ?>" onclick="return confirm('Are you sure to delete this item?/n <?= $task->name ?>');">x</a>
              <div class="info">
                <span style="padding-right:12px;font-size:11px">Created_At <?= $task->created_at ?></span>
              </div>
            <?php endforeach; ?>
            <?php else: ?> 
            <li>No Task Here...</li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
    <script src='//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js'></script><script  src="assets/js/script.js"></script>
    <script>
      $(document).ready(function(){

         $('.isDone').click(function(){
          var tid = $(this).attr('data-taskId');
          $.ajax({
            url : "process/ajax-handler.php",
            method : "post",
            data : {action : "doneSwitch",taskId: tid},
            success : function(response){
              if(response == '1'){
                  location.reload();
              }else{
                  alert(response);
              }
            }
          });
        });

        $('#addFolderBtn').click(function(){
          var input = $('#addFolderInput');
          $.ajax({
            url : "process/ajax-handler.php",
            method : "post",
            data : {action : "addFolder",folderName: input.val()},
            success : function(response){
              if(response == '1'){
                  location.reload();
              }else{
                  alert(response);
              }
            }
          });
        });

        $('#addTaskInput').on('keypress' , function(e){
          e.stopPropagation();
          if(e.which == 13){
          $.ajax({
            url : "process/ajax-handler.php",
            method : "post",
            data : {action : "addTask",folderId: <?= $_GET['folder_id'] ?? 0 ?> ,taskTitle: $('#addTaskInput').val()},
            success : function(response){
              if(response == '1'){
                  location.reload();
              }else{
                  alert(response);
              }
            }
          });
          }
        });
        $('#addTaskInput').focus();
      });
    </script>
  </body>
  
</html>
