@extends('petOwner.master')

@section('content')
@php
use App\Models\pet_healthcare_records;
use App\Models\petOwnerProfileData;
$ownerData=petOwnerProfileData::where('owner_id',session()->get('user_id'))->first();

$pet_health_care_data = pet_healthcare_records::where('owner_id', session()->get('user_id'))->get();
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

@endif
  
          </div>
  </div>
</nav>

<h1>🐾 Pet Health Records</h1>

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
  <button class="btn btn-add" onclick="openAddModal()">+ Add Record</button>
  <table id="recordTable">
    <thead>
      <tr>
        <th>Pet Name</th>
        <th>Date</th>
        <th>Type</th>
        <th>Description</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
    @foreach($pet_health_care_data as $petData)
      <tr>
        <td>{{ $petData->pet_name }}</td>
        <td>{{ $petData->date }}</td>
        <td>{{ $petData->type }}</td>
        <td>{{ $petData->description }}</td>
        <td>
          <button class="btn btn-update" onclick="openUpdateModal(this, {{ $petData->id }})">Edit</button>
          <button class="btn btn-delete">
            <a href="{{ url('delete_pet_health_record', $petData->id) }}" class="text-white text-decoration-none">Delete</a>
          </button>
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
</div>

<div id="addModal" class="modal">
  <div class="modal-content">
    <h2>Add Record</h2>
    <form id="addRecordForm" method="post" action="{{ url('add_pet_health_record') }}">
      @csrf
      <input type="text" id="addPetName" name="pet_name" placeholder="Pet Name" required>
      <input type="date" id="addDate" name="date" required>
      <select id="addType" name="type" required>
        <option value="Vaccination">Vaccination</option>
        <option value="Allergy">Allergy</option>
        <option value="Illness">Illness</option>
        <option value="Treatment">Treatment</option>
      </select>
      <textarea id="addDesc" name="description" placeholder="Description" required></textarea>
      <div class="modal-actions">
        <button type="submit" class="btn btn-add">Save</button>
        <button type="button" class="btn btn-delete" onclick="closeModal('addModal')">Cancel</button>
      </div>
    </form>
  </div>
</div>

<div id="editModal" class="modal">
  <div class="modal-content">
    <h2>Edit Record</h2>
    <form id="editRecordForm" method="post" action="">
      @csrf
      <input type="hidden" id="editId" name="id">
      <input type="text" id="editPetName" name="pet_name" placeholder="Pet Name" required>
      <input type="date" id="editDate" name="date" required>
      <select id="editType" name="type" required>
        <option value="Vaccination">Vaccination</option>
        <option value="Allergy">Allergy</option>
        <option value="Illness">Illness</option>
        <option value="Treatment">Treatment</option>
      </select>
      <textarea id="editDesc" name="description" placeholder="Description" required></textarea>
      <div class="modal-actions">
        <button type="button" class="btn btn-add" onclick="updateRow()">Save Changes</button>
        <button type="button" class="btn btn-delete" onclick="closeModal('editModal')">Cancel</button>
      </div>
    </form>
  </div>
</div>

<div id="deleteModal" class="modal">
  <div class="modal-content">
    <h2>Delete Record</h2>
    <p>Are you sure you want to delete this record?</p>
    <div class="modal-actions">
      <button type="button" class="btn btn-delete" onclick="confirmDelete()">Yes, Delete</button>
      <button type="button" class="btn btn-update" onclick="closeDeleteModal()">Cancel</button>
    </div>
  </div>
</div>

<script>
let editRow = null;

function openAddModal() {
  document.getElementById("addRecordForm").reset();
  document.getElementById("addModal").style.display = "block";
}

function openUpdateModal(btn, recordId) {
  editRow = btn.parentNode.parentNode;

  const petName = editRow.cells[0].innerText;
  const date = editRow.cells[1].innerText;
  const type = editRow.cells[2].innerText;
  const description = editRow.cells[3].innerText;

  document.getElementById("editId").value = recordId;
  document.getElementById("editPetName").value = petName;
  document.getElementById("editDate").value = date;
  document.getElementById("editDesc").value = description;

  let typeSelect = document.getElementById("editType");
  for (let option of typeSelect.options) {
    if (option.value === type) {
      option.selected = true;
      break;
    }
  }

  const formAction = `/update_pet_health_record/${recordId}`;
  document.getElementById("editRecordForm").action = formAction;

  document.getElementById("editModal").style.display = "block";
}

function updateRow() {
  const petName = document.getElementById("editPetName").value;
  const date = document.getElementById("editDate").value;
  const type = document.getElementById("editType").value;
  const description = document.getElementById("editDesc").value;


  const formAction = document.getElementById("editRecordForm").action;


  document.getElementById("editRecordForm").submit();

  closeModal('editModal');
}

function closeModal(modalId) {
  document.getElementById(modalId).style.display = "none";
}

window.onclick = function(e) {
  if (e.target == document.getElementById("addModal")) closeModal('addModal');
  if (e.target == document.getElementById("editModal")) closeModal('editModal');
}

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
</script>

@endsection
