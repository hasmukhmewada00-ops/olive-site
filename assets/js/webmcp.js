/* WebMCP: lets an AI agent in the visitor's browser read Olive's facts and fill in the
   enquiry form. It never sends the form; the visitor checks it and presses Send. */
(function () {
  var mc = navigator.modelContext || document.modelContext;
  if (!mc || typeof mc.registerTool !== 'function') return;

  function reply(text) { return { content: [{ type: 'text', text: text }] }; }
  function add(tool) { try { var r = mc.registerTool(tool); if (r && r.catch) r.catch(function () {}); } catch (e) {} }

  add({
    name: 'get_olive_catering_info',
    description: 'Get facts about Olive Catering Company, a pure veg and Jain caterer in Gandhidham, Kutch: services, areas served, food safety, contact details, common questions and page links.',
    inputSchema: { type: 'object', properties: {} },
    annotations: { readOnlyHint: true },
    execute: function () {
      return fetch('/llms.txt').then(function (r) {
        if (!r.ok) throw new Error('Information is not available right now.');
        return r.text();
      }).then(reply);
    }
  });

  var form = document.getElementById('enquiry-form');
  if (!form) return;
  var types = Array.prototype.map.call(form.elements.event_type.options, function (o) { return o.value; }).filter(Boolean);

  add({
    name: 'fill_catering_enquiry',
    description: 'Fill in the catering enquiry form on this page with the visitor\'s details. This does not send it: the visitor must review the form and press "Send enquiry".',
    inputSchema: {
      type: 'object',
      properties: {
        name: { type: 'string', description: 'Visitor\'s name' },
        phone: { type: 'string', description: '10-digit Indian mobile number' },
        event_type: { type: 'string', enum: types, description: 'Type of event' },
        event_date: { type: 'string', description: 'Event date as YYYY-MM-DD' },
        guests: { type: 'integer', minimum: 1, maximum: 20000, description: 'Approximate number of guests' },
        message: { type: 'string', description: 'Anything else, such as Jain menu, live counters or venue' }
      }
    },
    execute: function (input) {
      var done = [];
      ['name', 'phone', 'event_type', 'event_date', 'guests', 'message'].forEach(function (key) {
        var el = form.elements[key];
        if (!el || !input || input[key] === undefined || input[key] === null) return;
        el.value = String(input[key]);
        if (el.value === '') return;
        el.dispatchEvent(new Event('input', { bubbles: true }));
        el.dispatchEvent(new Event('change', { bubbles: true }));
        done.push(key);
      });
      form.scrollIntoView({ block: 'center' });
      return reply(done.length
        ? 'Filled in: ' + done.join(', ') + '. Not sent yet. Ask the visitor to check the form and press "Send enquiry".'
        : 'Nothing was filled in. Provide at least one valid field.');
    }
  });
})();
