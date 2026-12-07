<template>
  <section class="content overflow-x-hidden overflow-y-auto h-100 m-0 p-4">
    <article class="card shadow-lg mx-auto w-100">
      <div class="card-header bg-primary text-light">
        <h5 class="fw-bold mb-0">
          {{ $t('cookiesPolicy.title') }}
        </h5>
      </div>
      <div class="card-body">
        <p class="text-muted text-end mb-3">
          <small><strong>{{ $t('cookiesPolicy.lastUpdated') }}:</strong> {{ $t('cookiesPolicy.date') }}</small>
        </p>
        <i18n
          path="cookiesPolicy.intro"
          tag="p"
        >
          <template #host>
            <strong>{{ getHost }}</strong>
          </template>
        </i18n>
        <h5 class="fw-bold">
          {{ $t('cookiesPolicy.whatAre.title') }}
        </h5>
        <p>{{ $t('cookiesPolicy.whatAre.text') }}</p>
        <h5 class="fw-bold">
          {{ $t('cookiesPolicy.types.title') }}
        </h5>
        <p>{{ $t('cookiesPolicy.types.intro') }}</p>
        <div class="bg-white p-3 rounded border mb-3">
          <h6>{{ $t('cookiesPolicy.essential.title') }}</h6>
          <p class="mb-0">
            {{ $t('cookiesPolicy.essential.text') }}
          </p>
        </div>
        <div class="bg-white p-3 rounded border mb-3">
          <h6>{{ $t('cookiesPolicy.analytics.title') }}</h6>
          <p class="mb-0">
            {{ $t('cookiesPolicy.analytics.text') }}
          </p>
        </div>
        <div class="bg-white p-3 rounded border mb-3">
          <h6>{{ $t('cookiesPolicy.security.title') }}</h6>
          <i18n
            path="cookiesPolicy.security.text"
            tag="p"
            class="mb-0"
          >
            <template #privacy>
              <a
                href="https://policies.google.com/privacy"
                target="_blank"
                rel="noopener noreferrer"
              >{{ $t('privacyPolicy.links.privacy') }}</a>
            </template>
            <template #terms>
              <a
                href="https://policies.google.com/terms"
                target="_blank"
                rel="noopener noreferrer"
              >{{ $t('privacyPolicy.links.googleTerms') }}</a>
            </template>
          </i18n>
        </div>
        <h5 class="fw-bold">
          {{ $t('cookiesPolicy.managing.title') }}
        </h5>
        <p>{{ $t('cookiesPolicy.managing.text') }}</p>
        <h5 class="fw-bold">
          {{ $t('cookiesPolicy.changes.title') }}
        </h5>
        <p>{{ $t('cookiesPolicy.changes.text') }}</p>
        <h5 class="fw-bold">
          {{ $t('cookiesPolicy.contact.title') }}
        </h5>
        <i18n
          path="cookiesPolicy.contact.text"
          tag="p"
          class="mb-0"
        >
          <template #email>
            <a href="mailto:info@xiaojl.dev">info@xiaojl.dev</a>
          </template>
          <template #privacyPolicy>
            <a href="#privacy">{{ $t('privacyPolicy.title') }}</a>
          </template>
        </i18n>
      </div>
    </article>
  </section>
</template>

<script>
import Component from 'vue-class-component';
import Program from '@programs/Program';
import IconCookies from '@assets/icons/cookies.png';

@Component({
  name: 'CookiesPolicy',
  props: {
    id: {
      type: String,
      required: true
    }
  },
  computed: {
    getHost() {
      return window.location.hostname;
    }
  },
  watch: {
    '$i18n.locale'() {
      this.title = this.$t ? this.$t('cookiesPolicy.title') : 'Cookies Policy';
    }
  },
  mounted() {
    this.init();
  },
  methods: {
    init() { }
  }
})
export default class CookiesPolicy extends Program {
  created() {
    this.titleKey = 'cookiesPolicy.title';
    this.title = this.$t ? this.$t('cookiesPolicy.title') : 'Cookies Policy';
    this.widthDefault = 400;
    this.heightDefault = 600;
    this.maximizedDefault = true;
    this.xDefault = this.$widthScreenContent / 2 - this.widthDefault / 2;
    this.yDefault = this.$heightScreenContent / 2 - this.heightDefault / 2;
    this.iconSrc = IconCookies;
    this.window = null;
  }
}
</script>

<style lang="scss" scoped>
.content>article {
  max-width: 600px;
}
</style>
