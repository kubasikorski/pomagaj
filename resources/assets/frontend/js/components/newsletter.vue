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
          <form v-if="!isCompleted">
            <div class="form-group">
              <label for="email" class="col-form-label">Zapisz się do naszego newslettera:</label>
              <newsletter-form v-model="email" :hasErrors="hasErrors" :errorContent="errorContent"></newsletter-form>
            </div>
            <div class="form-check">
              <input v-model="approvals" value="1" type="checkbox" class="form-check-input"
                     v-bind:class="{ 'is-invalid': approvalsError }" id="approvals">
              <label class="form-check-label small" for="approvals">Wyrażam zgodę na przetwarzanie moich danych
                osobowych
                przez Fundację Dzieciom POMAGAJ w celu korzystania z usługi „Newsletter”. Oświadczam, że zapoznałem/am
                się z pouczeniem dotyczącym prawa dostępu do treści moich danych i możliwości ich poprawiania. Jestem
                świadom/a, iż moja zgoda może być odwołana w każdym czasie, co skutkować będzie usunięciem moich danych
                osobowych z bazy danych Fundacji. Oświadczam, iz zapoznałem/am się z <a target="_blank"
                                                                                        href="/pl/rodo/informacje-ogolne">informacją
                  dot. przetwarzania
                  danych osobowych</a> oraz <a target="_blank" href="/pl/rodo/polityka-prywatnosci">polityką
                  prywatności</a>.</label>
            </div>
          </form>
          <div v-else>
            <h3>Dziękujemy!</h3>
            <br>
            <p>Twój adres został zapisany do naszego newslettera.</p>
            <p>Na podany przez Ciebie adres e-mail przesłaliśmy link aktywacyjny.</p>
          </div>
        </div>
        <div class="modal-footer" v-if="!isCompleted">
          <button type="button" v-on:click="submitForm()" :disabled="isWaiting" class="btn btn-primary"><i v-if="isWaiting" class="fa fa-fw fa-spinner fa-spin"></i> Zapisz się!</button>
          <button type="button" data-dismiss="modal" class="btn btn-secondary">Nie, dziękuję</button>
        </div>
        <div class="modal-footer" v-else>
          <button type="button" data-dismiss="modal" class="btn btn-secondary">Zamknij okno</button>
        </div>
      </div>
    </div>
  </div>


</template>

<script>
import NewsletterForm from "./newsletter-form"

export default {
  name: "Newsletter",
  data() {
    return {
      email: "",
      approvals: false,
      isWaiting: false,
      isModalVisible: false,
      hasErrors: false,
      isCompleted: false,
      errorContent: "",
      approvalsError: false,
    }
  },

  components: {
    NewsletterForm
  },
  mounted() {
    var storageStatus = localStorage.getItem('newsletterModalStatus');
    if (!storageStatus) {
      document.addEventListener('DOMContentLoaded', function () {
        $('#newsletterModalCenter').modal('show');
        this.isCompleted = false;
        $('#newsletterModalCenter').on('hidden.bs.modal', function (e) {
          localStorage.setItem('newsletterModalStatus', 'closed');
          this.isCompleted = false;
          this.email = "";
        })
      });
    }
  },

  methods: {
    submitForm() {

      this.isCompleted = false;
      this.hasErrors = false;
      this.errorContent = '';
      this.approvalsError = false;
      this.isWaiting = true;
      axios.post('/newsletter', {
        email: this.email,
        approvals: this.approvals
      }).then(response => {
        this.isCompleted = true;
        this.isWaiting = false;
        localStorage.setItem('newsletterModalStatus', 'completed');
      }).catch(error => {
        this.hasErrors = true;
        this.isWaiting = false;
        if (error.response.status == 422) {
          if(error.response.data.errors.email) {
            this.errorContent = error.response.data.errors.email[0];
          }
          this.approvalsError = (error.response.data.errors.approvals ? true : false);
        }
        if (error.response.status == 400) {
          this.errorContent = error.response.data.Description;
        }
      });
    },
    closeModal() {
      $('#newsletterModalCenter').modal('hide');
    }
  },
}
</script>
