<template>
  <section class="content overflow-x-hidden overflow-y-auto h-100 m-0 p-4">
    <article class="card shadow-lg mx-auto w-100">
      <div class="card-header bg-primary text-light">
        <h5 class="fw-bold mb-0">
          {{ $t('privacyPolicy.title') }}
        </h5>
      </div>
      <div class="card-body">
        <p class="text-muted text-end mb-3">
          <small><strong>{{ $t('privacyPolicy.lastUpdated') }}:</strong> {{ $t('privacyPolicy.date') }}</small>
        </p>
        <i18n
          path="privacyPolicy.intro"
          tag="p"
        >
          <template #host>
            <strong>{{ getHost }}</strong>
          </template>
        </i18n>
        <h5 class="fw-bold">
          {{ $t('privacyPolicy.controller.title') }}
        </h5>
        <i18n
          path="privacyPolicy.controller.text"
          tag="p"
        >
          <template #email>
            <a :href="`mailto:${contactEmail}`">{{ contactEmail }}</a>
          </template>
        </i18n>
        <h5 class="fw-bold">
          {{ $t('privacyPolicy.processing.title') }}
        </h5>
        <div
          v-for="activity in activities"
          :key="activity"
          class="bg-white p-3 rounded border mb-3"
        >
          <h6>{{ $t(`privacyPolicy.processing.${activity}.title`) }}</h6>
          <ul class="mb-0 ps-3">
            <li
              v-for="field in fields"
              :key="field"
            >
              <strong>{{ $t(`privacyPolicy.processing.labels.${field}`) }}:</strong>
              {{ $t(`privacyPolicy.processing.${activity}.${field}`) }}
            </li>
          </ul>
        </div>
        <h5 class="fw-bold">
          {{ $t('privacyPolicy.recipients.title') }}
        </h5>
        <i18n
          path="privacyPolicy.recipients.text"
          tag="p"
        >
          <template #googlePrivacy>
            <a
              href="https://policies.google.com/privacy"
              target="_blank"
              rel="noopener noreferrer"
            >{{ $t('privacyPolicy.links.googlePrivacy') }}</a>
          </template>
        </i18n>
        <h5 class="fw-bold">
          {{ $t('privacyPolicy.rights.title') }}
        </h5>
        <i18n
          path="privacyPolicy.rights.text"
          tag="p"
        >
          <template #email>
            <a :href="`mailto:${contactEmail}`">{{ contactEmail }}</a>
          </template>
          <template #aepd>
            <a
              href="https://www.aepd.es"
              target="_blank"
              rel="noopener noreferrer"
            >www.aepd.es</a>
          </template>
        </i18n>
        <h5 class="fw-bold">
          {{ $t('privacyPolicy.cookies.title') }}
        </h5>
        <i18n
          path="privacyPolicy.cookies.text"
          tag="p"
        >
          <template #cookiesPolicy>
            <a href="#cookies">{{ $t('cookiesPolicy.title') }}</a>
          </template>
        </i18n>
        <h5 class="fw-bold">
          {{ $t('privacyPolicy.changes.title') }}
        </h5>
        <p class="mb-0">
          {{ $t('privacyPolicy.changes.text') }}
        </p>
      </div>
    </article>
  </section>
</template>

<script>
import Component from 'vue-class-component';
import Program from '@programs/Program';
import IconInfo from '@assets/icons/info.png';

@Component({
  name: 'PrivacyPolicy',
  props: {
    id: {
      type: String,
      required: true
    }
  },
  data() {
    return {
      contactEmail: 'info@xiaojl.dev',
      activities: ['contact', 'analytics', 'recaptcha'],
      fields: ['data', 'purpose', 'legalBasis', 'retention']
    };
  },
  computed: {
    getHost() {
      return window.location.hostname;
    }
  }
})
export default class PrivacyPolicy extends Program {
  created() {
    this.titleKey = 'privacyPolicy.title';
    this.title = this.$t ? this.$t('privacyPolicy.title') : 'Privacy Policy';
    this.widthDefault = 400;
    this.heightDefault = 600;
    this.maximizedDefault = true;
    this.xDefault = this.$widthScreenContent / 2 - this.widthDefault / 2;
    this.yDefault = this.$heightScreenContent / 2 - this.heightDefault / 2;
    this.iconSrc = IconInfo;
    this.window = null;
  }
}
</script>

<style lang="scss" scoped>
.content>article {
  max-width: 600px;
}
</style>
