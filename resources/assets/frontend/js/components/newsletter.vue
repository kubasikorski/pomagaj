<template>

  <div class="modal fade" id="newsletterModalCenter" tabindex="-1" role="dialog"
       aria-labelledby="newsletterModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="newsletterModalLongTitle">Newsletter</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Zamknij">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form>
            <div class="form-group">
              <label for="email" class="col-form-label">Zapisz się do newslettera:</label>
              <input type="email" v-model="email" placeholder="Twój adres e-mail" class="form-control" id="email">
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary">Zapisz się!</button>
        </div>
      </div>
    </div>
  </div>


</template>

<script>

export default {

  data() {
    return {
      email: "",
      isModalVisible: false,
    }
  },

  components: {},
  mounted() {
    document.addEventListener('DOMContentLoaded', function () {
      $('#newsletterModalCenter').modal('show');
      $('#newsletterModalCenter').on('hidden.bs.modal', function (e) {
        alert(1);
      })
    });
  },

  methods: {},
}
</script>
