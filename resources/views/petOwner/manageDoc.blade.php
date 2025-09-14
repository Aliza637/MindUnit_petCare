@extends('petOwner.master')

@section('content')
@php
use App\Models\pet_documents_records;
use App\Models\petOwnerProfileData;
$ownerDataImg=petOwnerProfileData::where('owner_id',session()->get('user_id'))->first();

$ownerData = pet_documents_records::where('owner_id', session()->get('user_id'))->get();
@endphp

<nav class="navbar navbar-dark mb-4">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center">
      <button class="btn btn-outline-light d-lg-none me-3" id="sidebarToggle">
        <i data-feather="menu"></i>
      </button>
      <span class="navbar-brand mb-0 h1">Pet Owner Dashboard</span>
    </div>

    <div class="d-flex align-items-center">
      <span class="text-white me-2 fw-semibold">{{session()->get('user_name')}}</span>
      @if(isset($ownerData->owner_img))
      <img     src="{{ asset('images/ownerImages/' . $ownerData->owner_img) }}" 

   
      alt="Admin"
           class="rounded-circle"
           style="width:40px; height:40px; object-fit:cover;"
           onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=Admin&background=0D8ABC&color=fff';">
  
           @else
           <img     src="{{ asset('images/ownerImages/default.jpg') }}" 

   
alt="Admin"
     class="rounded-circle"
     style="width:40px; height:40px; object-fit:cover;"
     onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=Admin&background=0D8ABC&color=fff';">

@endif    </div>
  </div>
</nav>

<h1 style="text-align: center;color: #FF8C00;">📂 Manage Pet Documents</h1>

@if($errors->any())
  @foreach($errors->all() as $error)
    <p class="alert alert-danger">{{ $error }}</p>
  @endforeach
@endif

@if(session()->has('success'))
  <p class="alert alert-success">{{ session()->get('success') }}</p>
@endif

@if(session()->has('danger'))
  <p class="alert alert-danger">{{ session()->get('danger') }}</p>
@endif

<div class="section">
  <button class="btn btn-add" onclick="openAddModal()">+ Add Document</button>
  <table id="docTable">
    <tr>
      <th>Document (File)</th><th>Category</th><th>Actions</th>
    </tr>
    @if($ownerData)
      @foreach($ownerData as $ownerData)
      <tr data-id="{{ $ownerData->id }}">
        <td>{{ $ownerData->document }}</td>
        <td>{{ $ownerData->category }}</td>
        <td>
          <button class="btn btn-update" onclick="openUpdateModal(this)">Update</button>
          <button class="btn btn-delete" type="submit">
            <a href="delete_pet_document/{{ $ownerData->id }}" class="text-white text-decoration-none"
            >Delete</a>
          </button>
        </td>
      </tr>
      <!-- Update Document Modal -->
<div id="updateModal" class="modal">
  <div class="modal-content">
    <h2>Update Document</h2>
    <form id="updateForm" enctype="multipart/form-data" method="post" action="update_pet_document/{{ $ownerData->id }}">
      @csrf
      <input type="hidden" id="updateDocId" name="id">
      <div id="existingFileInfo" style="margin-bottom:10px; font-weight: 500;"></div>
      <input type="file" id="updateDocFile" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx,.txt" name="document">
      <img id="updateFilePreview" src="" alt="Image Preview" style="display:none; max-width: 100%; max-height: 150px; margin-top: 10px; border: 1px solid #ccc; border-radius: 4px;">
      <select id="updateDocCategory" name="category" required>
        <option value="NULL">-- Select Category --</option>
        <option value="Vet Certificate">Vet Certificate</option>
        <option value="X-Ray">X-Ray</option>
        <option value="Lab Report">Lab Report</option>
        <option value="Insurance">Insurance</option>
        <option value="Other">Other</option>
      </select>
      <div class="modal-actions">
        <button type="submit" class="btn btn-add">         
          
        Update</button>
        <button type="button" class="btn btn-delete" onclick="closeUpdateModal()">Cancel</button>
      </div>
    </form>
  </div>
</div>
      @endforeach
    @endif
  </table>
</div>

<!-- Add Document Modal -->
<div id="addModal" class="modal">
  <div class="modal-content">
    <h2>Add Document</h2>
    <form id="addForm" enctype="multipart/form-data" method="post" action="add_pet_document">
      @csrf
      <input type="file" id="addDocFile" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx,.txt" name="document" required>
      <img id="addFilePreview" src="" alt="Image Preview" style="display:none; max-width: 100%; max-height: 150px; margin-top: 10px; border: 1px solid #ccc; border-radius: 4px;">
      <select id="addDocCategory" name="category" required>
        <option value="NULL">-- Select Category --</option>
        <option value="Vet Certificate">Vet Certificate</option>
        <option value="X-Ray">X-Ray</option>
        <option value="Lab Report">Lab Report</option>
        <option value="Insurance">Insurance</option>
        <option value="Other">Other</option>
      </select>
      <div class="modal-actions">
        <button type="submit" class="btn btn-add">Save</button>
        <button type="button" class="btn btn-delete" onclick="closeAddModal()">Cancel</button>
      </div>
    </form>
  </div>
</div>



<div id="deleteModal" class="modal">
  <div class="modal-content">
    <h2>Delete Document</h2>
    <p>Are you sure you want to delete this document?</p>
    <div class="modal-actions">
      <button type="button" class="btn btn-delete" onclick="confirmDelete()">Yes, Delete</button>
      <button type="button" class="btn btn-update" onclick="closeDeleteModal()">Cancel</button>
    </div>
  </div>
</div>

<script>
let deleteRow = null;

function openAddModal() {
  document.getElementById("addForm").reset();
  document.getElementById("addModal").style.display = "block";
  document.getElementById("addFilePreview").style.display = "none";
}

function closeAddModal() {
  document.getElementById("addModal").style.display = "none";
}

function openUpdateModal(btn) {
  const row = btn.parentNode.parentNode;
  const docName = row.cells[0].innerText;
  const category = row.cells[1].innerText;
  const docId = row.getAttribute('data-id');

  document.getElementById("updateForm").reset();
  document.getElementById("updateDocId").value = docId;
  document.getElementById("existingFileInfo").innerText = "Current file: " + docName;
  document.getElementById("updateDocCategory").value = category;

  document.getElementById("updateFilePreview").style.display = "none";
  document.getElementById("updateModal").style.display = "block";
}

function closeUpdateModal() {
  document.getElementById("updateModal").style.display = "none";
}

document.getElementById('addDocFile').addEventListener('change', function(event) {
  const file = event.target.files[0];
  const preview = document.getElementById('addFilePreview');

  if (file && file.type.startsWith('image/')) {
    const reader = new FileReader();
    reader.onload = function(e) {
      preview.src = e.target.result;
      preview.style.display = 'block';
    }
    reader.readAsDataURL(file);
  } else {
    preview.src = '';
    preview.style.display = 'none';
  }
});

document.getElementById('updateDocFile').addEventListener('change', function(event) {
  const file = event.target.files[0];
  const preview = document.getElementById('updateFilePreview');

  if (file && file.type.startsWith('image/')) {
    const reader = new FileReader();
    reader.onload = function(e) {
      preview.src = e.target.result;
      preview.style.display = 'block';
    }
    reader.readAsDataURL(file);
  } else {
    preview.src = '';
    preview.style.display = 'none';
  }
});

function openDeleteModal(btn) {
  deleteRow = btn.parentNode.parentNode;
  document.getElementById("deleteModal").style.display = "block";
}

function confirmDelete() {
  if (deleteRow) deleteRow.remove();
  closeDeleteModal();
}

function closeDeleteModal() {
  document.getElementById("deleteModal").style.display = "none";
}

window.onclick = function(e) {
  if (e.target == document.getElementById("addModal")) closeAddModal();
  if (e.target == document.getElementById("updateModal")) closeUpdateModal();
  if (e.target == document.getElementById("deleteModal")) closeDeleteModal();
}
</script>

@endsection

